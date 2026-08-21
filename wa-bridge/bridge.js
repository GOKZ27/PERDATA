import { existsSync, readFileSync } from 'node:fs';
import { dirname, join } from 'node:path';
import { fileURLToPath } from 'node:url';
import makeWASocket, {
    DisconnectReason,
    fetchLatestBaileysVersion,
    useMultiFileAuthState,
} from '@whiskeysockets/baileys';
import pino from 'pino';
import qrcodeTerminal from 'qrcode-terminal';

/**
 * PERDATA WhatsApp Bridge (Baileys)
 *
 * Alur: pesan WA masuk -> POST ke /api/wa/inbound (Laravel) ->
 * balasan teks dikirim kembali ke pengirim.
 *
 * Jalankan sekali untuk scan QR dari nomor WA "admin" yang sudah
 * terdaftar di aplikasi. Sesi login tersimpan di folder auth/.
 */

const here = dirname(fileURLToPath(import.meta.url));

/** Muat KEY=VALUE dari berkas .env tanpa menimpa variabel yang sudah ada. */
function loadEnvFile(path) {
    if (!existsSync(path)) return;

    for (const line of readFileSync(path, 'utf8').split(/\r?\n/)) {
        const match = line.match(/^\s*([A-Za-z0-9_]+)\s*=\s*(.*)\s*$/);
        if (!match || line.trim().startsWith('#')) continue;

        const [, key, raw] = match;
        const value = raw.replace(/^["']|["']$/g, '');
        if (!(key in process.env)) process.env[key] = value;
    }
}

loadEnvFile(join(here, '..', '.env')); // .env Laravel (WA_BRIDGE_TOKEN)
loadEnvFile(join(here, '.env'));       // opsi override khusus bridge

const PERDATA_URL = process.env.PERDATA_URL || 'http://perdata.test/api/wa/inbound';
const BRIDGE_TOKEN = process.env.WA_BRIDGE_TOKEN || '';
const REPLAY_WINDOW_SECONDS = 60;

const logger = pino({ level: 'silent' });

async function askPerdata(sender, text) {
    try {
        const res = await fetch(PERDATA_URL, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                Accept: 'application/json',
                'X-WA-TOKEN': BRIDGE_TOKEN,
            },
            body: JSON.stringify({ sender, text }),
        });

        if (!res.ok) {
            console.error(`PERDATA merespons ${res.status}`);
            return res.status === 401
                ? 'Server menolak token bridge. Periksa WA_BRIDGE_TOKEN.'
                : 'Server sedang bermasalah, coba beberapa saat lagi.';
        }

        const data = await res.json();
        return data.reply || 'Balasan kosong dari server.';
    } catch (err) {
        console.error('Gagal menghubungi PERDATA:', err.cause?.code ?? err.message);
        return 'Tidak bisa menghubungi server PERDATA. Pastikan "composer dev" berjalan.';
    }
}

function extractText(message) {
    if (!message) return '';
    return (
        message.conversation ||
        message.extendedTextMessage?.text ||
        message.imageMessage?.caption ||
        ''
    ).trim();
}

async function start() {
    const { state, saveCreds } = await useMultiFileAuthState('./auth');
    const { version } = await fetchLatestBaileysVersion();

    const sock = makeWASocket({
        version,
        auth: state,
        logger,
        syncFullHistory: false,
        markOnlineOnConnect: false,
    });

    sock.ev.on('creds.update', saveCreds);

    sock.ev.on('connection.update', ({ connection, lastDisconnect, qr }) => {
        if (qr) {
            console.log('\nScan QR ini dari WhatsApp (Perangkat Tertaut):\n');
            qrcodeTerminal.generate(qr, { small: true });
        }

        if (connection === 'open') {
            console.log(`Terhubung ke WhatsApp. Bot PERDATA siap. (Ctrl+C untuk berhenti)`);
            console.log(`Webhook: ${PERDATA_URL} | Token: ${BRIDGE_TOKEN ? 'dimuat' : 'KOSONG'}`);
        }

        if (connection === 'close') {
            const code = lastDisconnect?.error?.output?.statusCode;
            if (code === DisconnectReason.loggedOut) {
                console.log('Sesi logout. Hapus folder auth/ lalu jalankan ulang untuk scan ulang.');
                return;
            }
            console.log(`Koneksi terputus (${code ?? '?'}), menyambung ulang...`);
            setTimeout(start, 3000);
        }
    });

    sock.ev.on('messages.upsert', async ({ messages, type }) => {
        if (type !== 'notify') return;

        for (const msg of messages) {
            const jid = msg.key.remoteJid || '';

            // Hanya chat pribadi; abaikan grup, status, dan pesan sendiri.
            if (!jid.endsWith('@s.whatsapp.net') || msg.key.fromMe) continue;

            // Abaikan replay antrean lama saat reconnect.
            const at = Number(msg.messageTimestamp);
            if (at && Math.abs(Date.now() / 1000 - at) > REPLAY_WINDOW_SECONDS) continue;

            const text = extractText(msg.message);
            if (!text) continue;

            const senderName = msg.pushName || jid.split('@')[0];
            console.log(`[${senderName}] ${text}`);

            const reply = await askPerdata(jid, text);
            await sock.sendMessage(jid, { text: reply });
        }
    });
}

if (!BRIDGE_TOKEN) {
    console.error('WA_BRIDGE_TOKEN belum diisi. Salin nilai dari .env Laravel.');
    process.exit(1);
}

start();
