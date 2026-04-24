<?php
// lang.php
// Centralized language system for VOTE.HUB
// Supports: 'id' (Bahasa Indonesia) and 'en' (English)

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Handle language switch via GET param ?lang=en or ?lang=id
if (isset($_GET['lang']) && in_array($_GET['lang'], ['id', 'en'])) {
    $_SESSION['vh_lang'] = $_GET['lang'];
    // Redirect back to same page without ?lang= param
    $redirect_url = strtok($_SERVER['REQUEST_URI'], '?');
    // Preserve other query params except 'lang'
    $params = $_GET;
    unset($params['lang']);
    if (!empty($params)) {
        $redirect_url .= '?' . http_build_query($params);
    }
    header("Location: $redirect_url");
    exit();
}

// Default to Indonesian
$lang = $_SESSION['vh_lang'] ?? 'id';

$translations = [
    'id' => [
        // --- NAV ---
        'nav_home'          => 'Beranda',
        'nav_how_it_works'  => 'Cara Kerja',
        'nav_node_active'   => 'NODE AKTIF',
        'nav_access_panel'  => 'Akses Panel',
        'nav_voting'        => 'Pemilihan Umum',
        'nav_results'       => 'Hasil Akhir',
        'nav_archives'      => 'Arsip',

        // --- FOOTER ---
        'footer_tagline'    => 'Infrastruktur demokrasi digital terdesentralisasi. Kami membangun ekosistem pemilihan yang aman, transparan, dan tidak dapat dimanipulasi untuk institusi masa depan.',
        'footer_systems_ok' => 'All Systems Operational',
        'footer_infra'      => 'Infrastruktur',
        'footer_net_status' => 'Network Status',
        'footer_encryption' => 'Protokol Enkripsi',
        'footer_node_arch'  => 'Arsitektur Node',
        'footer_audit_log'  => 'Audit Log Publik',
        'footer_resources'  => 'Sumber Daya',
        'footer_user_guide' => 'Panduan Pengguna',
        'footer_api_doc'    => 'Dokumentasi API',
        'footer_help'       => 'Pusat Bantuan',
        'footer_bug'        => 'Laporkan Bug',
        'footer_legal'      => 'Legalitas',
        'footer_privacy'    => 'Privacy Policy',
        'footer_tos'        => 'Terms of Service',
        'footer_integrity'  => 'Pakta Integritas',
        'footer_compliance' => 'Kepatuhan Data',
        'footer_updates'    => 'Dapatkan Pembaruan Sistem',
        'footer_sub_desc'   => 'Berlangganan untuk menerima notifikasi hasil pemilihan dan update server.',
        'footer_email_ph'   => 'Alamat Email Akses',
        'footer_subscribe'  => 'Subscribe',
        'footer_copyright'  => '© %d VOTE.HUB CORE TECHNOLOGIES. ALL RIGHTS RESERVED.',

        // FOOTER2
        'footer2_monitor'   => 'Sistem ini dipantau secara ketat untuk menjamin integritas demokrasi. Segala bentuk manipulasi akan ditindak sesuai hukum yang berlaku.',
        'footer2_secure'    => 'Secure Encryption Active',
        'footer2_copyright' => '© 2026 VOTE.HUB CORE • UNIVERSITY EDITION',

        // --- INDEX ---
        'index_badge'       => 'Sistem Voting Terverifikasi',
        'index_hero_title'  => 'Pilihan Anda,',
        'index_hero_sub'    => 'Masa Depan Bersama.',
        'index_hero_desc'   => 'Platform pemungutan suara digital dengan identitas terverifikasi, audit jelas, dan pengalaman voting yang cepat di semua perangkat.',
        'index_access_node' => 'Access Node',
        'index_card_title'  => 'Masuk ke Ruang Voting',
        'index_card_desc'   => 'Login untuk memulai sesi pemilihan dan berpartisipasi dalam event yang sedang aktif.',
        'index_start_vote'  => 'Mulai Voting',
        'index_see_events'  => 'Lihat Event',
        'index_why_title'   => 'Kenapa Platform Ini',
        'index_auth_level'  => 'Auth_Level: Secure',
        'index_sec_title'   => 'Keamanan Terlapis',
        'index_sec_desc'    => 'Sistem validasi akses dan enkripsi data menjaga kerahasiaan suara setiap pemilih.',
        'index_flex_title'  => 'Akses Fleksibel',
        'index_flex_desc'   => 'Mendukung sesi publik maupun privat untuk berbagai jenis pemilihan dan organisasi.',
        'index_transp_title'=> 'Transparansi Hasil',
        'index_transp_desc' => 'Rekap suara disajikan rapi dan mudah dipantau tanpa mengorbankan privasi pemilih.',
        'index_ready_signal'=> 'Ready Signal',
        'index_cta_title'   => 'Siap Menentukan',
        'index_cta_sub'     => 'Pilihan Anda?',
        'index_cta_desc'    => 'Akses sesi yang aktif sekarang dan berikan suara Anda dengan aman.',
        'index_login_now'   => 'Login Sekarang',

        // --- LOGIN ---
        'login_tab_login'   => 'Masuk',
        'login_tab_register'=> 'Daftar',
        'login_title'       => 'Akses Sistem',
        'login_subtitle'    => 'Masukkan Identitas Terverifikasi',
        'login_npm_label'   => 'NPM Mahasiswa',
        'login_pin_label'   => 'PIN Keamanan',
        'login_btn'         => 'Otentikasi',
        'register_title'    => 'Registrasi Baru',
        'register_subtitle' => 'Validasi NIM: 22 - 27 | Maks: 400',
        'register_npm_label'=> 'NPM (10 Digit)',
        'register_email_label'=> 'Email Institusi',
        'register_btn'      => 'Minta Kode PIN',
        'login_internal'    => 'Otoritas Internal',
        'login_secure_terminal'=> 'Secure Terminal Access',
        'npm_error'         => 'DATA DITOLAK: STRUKTUR NIM TIDAK VALID',

        // --- PANDUAN ---
        'panduan_badge'     => 'Protokol',
        'panduan_badge_sub' => 'Memilih.',
        'panduan_desc'      => 'Ikuti standarisasi operasional untuk memastikan hak suara Anda tercatat dengan valid dalam sistem VOTE.HUB.',
        'panduan_step1_num' => 'Langkah 01',
        'panduan_step1_title'=> 'Otentikasi Identitas',
        'panduan_step1_desc'=> 'Masukkan NPM/Identitas resmi Anda pada gerbang masuk untuk memverifikasi hak suara.',
        'panduan_step2_num' => 'Langkah 02',
        'panduan_step2_title'=> 'Seleksi Kandidat',
        'panduan_step2_desc'=> 'Pelajari visi dan misi setiap kandidat dalam bilik suara digital yang aman.',
        'panduan_step3_num' => 'Langkah 03',
        'panduan_step3_title'=> 'Konfirmasi Final',
        'panduan_step3_desc'=> 'Klik "Kirim Suara" dan sistem akan melakukan enkripsi instan pada pilihan Anda.',
        'panduan_arch_title'=> 'Arsitektur',
        'panduan_arch_sub'  => 'Keamanan.',
        'panduan_arch_std'  => 'Encryption Standard: AES-256 GCM',
        'panduan_e2e_title' => 'End-to-End',
        'panduan_e2e_desc'  => 'Data dienkripsi pada perangkat pemilih sebelum dikirim ke database pusat.',
        'panduan_zk_title'  => 'Zero Knowledge',
        'panduan_zk_desc'   => 'Sistem memisahkan metadata pemilih dari konten suara untuk anonimitas mutlak.',
        'panduan_audit_title'=> 'Audit Immutability',
        'panduan_audit_desc'=> 'Setiap suara yang masuk dikunci dan tidak dapat diubah oleh administrator sekalipun.',

        // --- BALLOT ---
        'ballot_badge'      => 'Bilik Suara Terverifikasi',
        'ballot_hero_title' => 'Suara Anda,',
        'ballot_hero_sub'   => 'Masa Depan Kita.',
        'ballot_hero_desc'  => 'Identitas Anda telah divalidasi dengan sukses. Kami menjamin kerahasiaan penuh atas pilihan Anda.',
        'ballot_decision'   => 'Decision Branches',
        'ballot_auth_level' => 'Auth_Level: Global',
        'ballot_open_ch'    => 'Open Channel',
        'ballot_new_mission'=> 'Inisiasi',
        'ballot_new_mission_sub'=> 'Misi Baru.',
        'ballot_submit_desc'=> 'Ajukan node taktis baru untuk otorisasi Komandan. Semua proposal ditinjau keamanannya sebelum disiarkan publik.',
        'ballot_build_event'=> 'Buat Event Baru',
        'ballot_enter_room' => 'Masuk Ruang Pemilihan',
        'ballot_no_active'  => 'Tidak Ada Sesi Aktif',
        'ballot_waiting'    => 'Menunggu Otorisasi Administrator',
        'ballot_public_node'=> 'Node Publik',
        'ballot_priv_node'  => 'Node Privat',
        'ballot_unlock_btn' => 'Buka Kunci',
        'ballot_unlock_ph'  => 'MASUKKAN KODE AKSES PRIVAT...',
        'ballot_err_invalid'=> 'Error: Node Tidak Ditemukan atau Akses Ditolak.',
        'ballot_err_whitelist'=> 'Akses Ditolak: Identitas Anda tidak terdaftar untuk Node Privat ini.',
        'ballot_err_pending'=> 'Pemberitahuan: Misi selesai, namun hasil masih menunggu verifikasi Admin.',

        // --- RESULTS ---
        'results_title'     => 'SAW',
        'results_title_sub' => 'Leaderboard.',
        'results_nav_title' => 'SAW',
        'results_nav_sub'   => 'Hasil.',
        'results_return'    => 'Kembali ke Bilik Aktif',
        'results_subtitle'  => 'Sistem Pendukung Keputusan Multi-Kriteria — Diranking Berdasarkan Nilai Bobot Rata-rata',
        'results_event_node'=> 'Event Node: #',
        'results_concluded' => 'Selesai Pada',
        'results_evaluators'=> 'Total Evaluator',
        'results_candidates'=> 'Kandidat',
        'results_method'    => 'Metode',
        'results_evaluations'=> 'Evaluasi',
        'results_evaluation_s'=> 'Evaluasi Diterima',
        'results_winner'    => 'Nilai SAW Rata-rata Tertinggi — Pemenang Keputusan',
        'results_no_completed'=> 'Belum Ada Misi Selesai',
        'results_check_back'=> 'Cek kembali setelah timer aktif berakhir.',

        // --- VOTE SUCCESS ---
        'vote_denied_title' => 'Akses',
        'vote_denied_sub'   => 'Ditolak.',
        'vote_denied_tag'   => 'Node Enkripsi Digunakan',
        'vote_denied_desc'  => 'Sistem mendeteksi bahwa identitas akademik Anda telah memberikan suara pada sesi pemilihan ini. Otorisasi ganda secara ketat dilarang oleh protokol keamanan.',
        'vote_success_title'=> 'Otorisasi',
        'vote_success_sub'  => 'Sukses.',
        'vote_success_tag'  => 'Data Enkripsi Diterima',
        'vote_success_desc' => 'Pilihan Anda telah dikunci secara permanen ke dalam vault database pusat. Terima kasih atas partisipasi Anda dalam menentukan masa depan.',
        'vote_back_btn'     => 'Kembali ke Terminal',

        // --- REGISTER ---
        'reg_title'         => 'Registrasi Pemilih',
        'reg_npm_label'     => 'Nomor Pokok Mahasiswa (10 Digit)',
        'reg_email_label'   => 'Email Institusi',
        'reg_submit'        => 'Request PIN Akses',
        'reg_already'       => 'Sudah terverifikasi?',
        'reg_login'         => 'Login Ke Panel',
    ],

    'en' => [
        // --- NAV ---
        'nav_home'          => 'Home',
        'nav_how_it_works'  => 'How It Works',
        'nav_node_active'   => 'NODE ACTIVE',
        'nav_access_panel'  => 'Access Panel',
        'nav_voting'        => 'General Election',
        'nav_results'       => 'Final Results',
        'nav_archives'      => 'Archives',

        // --- FOOTER ---
        'footer_tagline'    => 'Decentralized digital democracy infrastructure. We build secure, transparent, and tamper-proof election ecosystems for the institutions of tomorrow.',
        'footer_systems_ok' => 'All Systems Operational',
        'footer_infra'      => 'Infrastructure',
        'footer_net_status' => 'Network Status',
        'footer_encryption' => 'Encryption Protocol',
        'footer_node_arch'  => 'Node Architecture',
        'footer_audit_log'  => 'Public Audit Log',
        'footer_resources'  => 'Resources',
        'footer_user_guide' => 'User Guide',
        'footer_api_doc'    => 'API Documentation',
        'footer_help'       => 'Help Center',
        'footer_bug'        => 'Report a Bug',
        'footer_legal'      => 'Legal',
        'footer_privacy'    => 'Privacy Policy',
        'footer_tos'        => 'Terms of Service',
        'footer_integrity'  => 'Integrity Pact',
        'footer_compliance' => 'Data Compliance',
        'footer_updates'    => 'Get System Updates',
        'footer_sub_desc'   => 'Subscribe to receive election result notifications and server updates.',
        'footer_email_ph'   => 'Access Email Address',
        'footer_subscribe'  => 'Subscribe',
        'footer_copyright'  => '© %d VOTE.HUB CORE TECHNOLOGIES. ALL RIGHTS RESERVED.',

        // FOOTER2
        'footer2_monitor'   => 'This system is strictly monitored to ensure the integrity of democracy. Any form of manipulation will be prosecuted under applicable law.',
        'footer2_secure'    => 'Secure Encryption Active',
        'footer2_copyright' => '© 2026 VOTE.HUB CORE • UNIVERSITY EDITION',

        // --- INDEX ---
        'index_badge'       => 'Verified Voting System',
        'index_hero_title'  => 'Your Choice,',
        'index_hero_sub'    => 'Our Shared Future.',
        'index_hero_desc'   => 'A digital voting platform with verified identities, clear audit trails, and a fast voting experience on all devices.',
        'index_access_node' => 'Access Node',
        'index_card_title'  => 'Enter the Voting Room',
        'index_card_desc'   => 'Log in to start your election session and participate in currently active events.',
        'index_start_vote'  => 'Start Voting',
        'index_see_events'  => 'See Events',
        'index_why_title'   => 'Why This Platform',
        'index_auth_level'  => 'Auth_Level: Secure',
        'index_sec_title'   => 'Layered Security',
        'index_sec_desc'    => 'Access validation and data encryption keep every voter\'s choice completely confidential.',
        'index_flex_title'  => 'Flexible Access',
        'index_flex_desc'   => 'Supports both public and private sessions for various types of elections and organizations.',
        'index_transp_title'=> 'Transparent Results',
        'index_transp_desc' => 'Vote tallies are presented cleanly and easily monitored without sacrificing voter privacy.',
        'index_ready_signal'=> 'Ready Signal',
        'index_cta_title'   => 'Ready to Make',
        'index_cta_sub'     => 'Your Choice?',
        'index_cta_desc'    => 'Access an active session now and cast your vote securely.',
        'index_login_now'   => 'Login Now',

        // --- LOGIN ---
        'login_tab_login'   => 'Login',
        'login_tab_register'=> 'Register',
        'login_title'       => 'System Access',
        'login_subtitle'    => 'Enter Your Verified Identity',
        'login_npm_label'   => 'Student ID (NPM)',
        'login_pin_label'   => 'Security PIN',
        'login_btn'         => 'Authenticate',
        'register_title'    => 'New Registration',
        'register_subtitle' => 'NIM Validation: 22 - 27 | Max: 400',
        'register_npm_label'=> 'NPM (10 Digits)',
        'register_email_label'=> 'Institution Email',
        'register_btn'      => 'Request PIN Code',
        'login_internal'    => 'Internal Authority',
        'login_secure_terminal'=> 'Secure Terminal Access',
        'npm_error'         => 'DATA REJECTED: INVALID NIM STRUCTURE',

        // --- PANDUAN ---
        'panduan_badge'     => 'Protocol',
        'panduan_badge_sub' => 'For Voting.',
        'panduan_desc'      => 'Follow the operational standards to ensure your vote is recorded validly in the VOTE.HUB system.',
        'panduan_step1_num' => 'Step 01',
        'panduan_step1_title'=> 'Identity Authentication',
        'panduan_step1_desc'=> 'Enter your official NPM/ID at the access gate to verify your voting rights.',
        'panduan_step2_num' => 'Step 02',
        'panduan_step2_title'=> 'Candidate Selection',
        'panduan_step2_desc'=> 'Review the vision and mission of each candidate in a secure digital ballot booth.',
        'panduan_step3_num' => 'Step 03',
        'panduan_step3_title'=> 'Final Confirmation',
        'panduan_step3_desc'=> 'Click "Cast Vote" and the system will instantly encrypt your choice.',
        'panduan_arch_title'=> 'Security',
        'panduan_arch_sub'  => 'Architecture.',
        'panduan_arch_std'  => 'Encryption Standard: AES-256 GCM',
        'panduan_e2e_title' => 'End-to-End',
        'panduan_e2e_desc'  => 'Data is encrypted on the voter\'s device before being sent to the central database.',
        'panduan_zk_title'  => 'Zero Knowledge',
        'panduan_zk_desc'   => 'The system separates voter metadata from vote content for absolute anonymity.',
        'panduan_audit_title'=> 'Audit Immutability',
        'panduan_audit_desc'=> 'Every recorded vote is locked and cannot be altered even by an administrator.',

        // --- BALLOT ---
        'ballot_badge'      => 'Verified Ballot Booth',
        'ballot_hero_title' => 'Your Vote,',
        'ballot_hero_sub'   => 'Our Future.',
        'ballot_hero_desc'  => 'Your identity has been successfully validated. We guarantee full confidentiality of your choice.',
        'ballot_decision'   => 'Decision Branches',
        'ballot_auth_level' => 'Auth_Level: Global',
        'ballot_open_ch'    => 'Open Channel',
        'ballot_new_mission'=> 'Initiate',
        'ballot_new_mission_sub'=> 'New Mission.',
        'ballot_submit_desc'=> 'Submit a new tactical node for Commander Authorization. All proposals are subject to security review before public broadcast.',
        'ballot_build_event'=> 'Build New Event',
        'ballot_enter_room' => 'Enter Election Room',
        'ballot_no_active'  => 'No Active Broadcasts',
        'ballot_waiting'    => 'Waiting for Commander Authorization',
        'ballot_public_node'=> 'Public Node',
        'ballot_priv_node'  => 'Private Node',
        'ballot_unlock_btn' => 'Unlock',
        'ballot_unlock_ph'  => 'ENTER PRIVATE ACCESS CODE...',
        'ballot_err_invalid'=> 'Error: Node Not Found or Access Denied.',
        'ballot_err_whitelist'=> 'Access Denied: Your Identity is not cleared for this Private Node.',
        'ballot_err_pending'=> 'Notice: Mission concluded, but results are awaiting Admin verification.',

        // --- RESULTS ---
        'results_title'     => 'SAW',
        'results_title_sub' => 'Leaderboard.',
        'results_nav_title' => 'SAW',
        'results_nav_sub'   => 'Results.',
        'results_return'    => 'Return to Active Ballot',
        'results_subtitle'  => 'Multi-Criteria Decision Support — Ranked by Average Weighted Score',
        'results_event_node'=> 'Event Node: #',
        'results_concluded' => 'Concluded On',
        'results_evaluators'=> 'Total Evaluators',
        'results_candidates'=> 'Candidates',
        'results_method'    => 'Method',
        'results_evaluations'=> 'Evaluation',
        'results_evaluation_s'=> 'Evaluations Received',
        'results_winner'    => 'Highest Average SAW Score — Decision Winner',
        'results_no_completed'=> 'No Completed Missions',
        'results_check_back'=> 'Check back after the active timers expire.',

        // --- VOTE SUCCESS ---
        'vote_denied_title' => 'Access',
        'vote_denied_sub'   => 'Denied.',
        'vote_denied_tag'   => 'Encryption Node Used',
        'vote_denied_desc'  => 'The system detected that your academic identity has already cast a vote in this election session. Double authorization is strictly prohibited by security protocol.',
        'vote_success_title'=> 'Authorization',
        'vote_success_sub'  => 'Successful.',
        'vote_success_tag'  => 'Encrypted Data Received',
        'vote_success_desc' => 'Your choice has been permanently locked into the central database vault. Thank you for your participation in shaping the future.',
        'vote_back_btn'     => 'Return to Terminal',

        // --- REGISTER ---
        'reg_title'         => 'Voter Registration',
        'reg_npm_label'     => 'Student ID Number (10 Digits)',
        'reg_email_label'   => 'Institution Email',
        'reg_submit'        => 'Request Access PIN',
        'reg_already'       => 'Already verified?',
        'reg_login'         => 'Login to Panel',
    ],
];

// Helper function: get translated string
function __t($key) {
    global $lang, $translations;
    return $translations[$lang][$key] ?? $translations['id'][$key] ?? "[$key]";
}

// Helper: current lang
function current_lang() {
    global $lang;
    return $lang;
}
?>
