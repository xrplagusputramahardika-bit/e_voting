        </main>
    </div>
</div>

<!-- Command Palette Modal (Ctrl+K) -->
<div class="modal fade no-print" id="commandPaletteModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 rounded-4 shadow-lg overflow-hidden">
            <div class="p-3 border-bottom d-flex align-items-center gap-2">
                <i class="bi bi-search text-primary fs-5"></i>
                <input type="text" id="cmdPaletteInput" class="form-control border-0 shadow-none" placeholder="Ketik perintah atau halaman..." autocomplete="off">
                <span class="cmd-kbd">ESC</span>
            </div>
            <div class="list-group list-group-flush p-2">
                <a href="dashboard.php" class="list-group-item list-group-item-action border-0 rounded-3 d-flex align-items-center gap-2" data-cmd-item>
                    <i class="bi bi-grid-1x2-fill text-primary"></i><span>Dashboard Monitoring</span>
                </a>
                <a href="kandidat.php" class="list-group-item list-group-item-action border-0 rounded-3 d-flex align-items-center gap-2" data-cmd-item>
                    <i class="bi bi-people-fill text-info"></i><span>Manajemen Kandidat</span>
                </a>
                <a href="pemilih.php" class="list-group-item list-group-item-action border-0 rounded-3 d-flex align-items-center gap-2" data-cmd-item>
                    <i class="bi bi-person-vcard-fill text-success"></i><span>Manajemen Pemilih &amp; RFID</span>
                </a>
                <a href="cetak_kartu.php" target="_blank" class="list-group-item list-group-item-action border-0 rounded-3 d-flex align-items-center gap-2" data-cmd-item>
                    <i class="bi bi-qr-code text-dark"></i><span>Cetak Kartu Pemilih (QR)</span>
                </a>
                <a href="hasil.php" class="list-group-item list-group-item-action border-0 rounded-3 d-flex align-items-center gap-2" data-cmd-item>
                    <i class="bi bi-bar-chart-fill text-warning"></i><span>Quick Count &amp; Berita Acara</span>
                </a>
                <a href="pengaturan.php" class="list-group-item list-group-item-action border-0 rounded-3 d-flex align-items-center gap-2" data-cmd-item>
                    <i class="bi bi-sliders text-secondary"></i><span>Pengaturan Pemilihan</span>
                </a>
                <button type="button" id="cmdToggleTheme" class="list-group-item list-group-item-action border-0 rounded-3 d-flex align-items-center gap-2 text-start" data-cmd-item>
                    <i class="bi bi-moon-stars-fill text-primary"></i><span>Ganti Tema Terang / Gelap</span>
                </button>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="../assets/js/app.js"></script>
</body>
</html>
