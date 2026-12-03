<div class="modal fade" id="chatAdminModal" tabindex="-1" aria-labelledby="chatAdminModalLabel"
            aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content">
                    <div class="modal-header bg-danger text-white">
                        <div class="d-flex align-items-center">
                            <div class="avatar me-2">
                                <img src="/api/placeholder/40/40" alt="Admin Avatar" class="rounded-circle"
                                    width="40" height="40">
                            </div>
                            <div>
                                <h5 class="modal-title mb-0" id="chatAdminModalLabel">Chat dengan Admin</h5>
                                <small class="text-white-50">Online</small>
                            </div>
                        </div>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                            aria-label="Close"></button>
                    </div>
                    <div class="modal-body p-0">
                        <!-- Chat History Area -->
                        <div class="chat-history p-3" style="height: 400px; overflow-y: auto;">
                            <div class="chat-date text-center my-3">
                                <span class="badge bg-light text-dark">Kamis, 13 Maret 2025</span>
                            </div>

                            <!-- Admin Message -->
                            <div class="chat-message admin-message mb-3">
                                <div class="d-flex">
                                    <div class="avatar me-2 align-self-end">
                                        <img src="/api/placeholder/32/32" alt="Admin Avatar" class="rounded-circle"
                                            width="32" height="32">
                                    </div>
                                    <div>
                                        <div class="message bg-light rounded p-3 mb-1 shadow-sm">
                                            <p class="mb-0">Selamat datang di sistem pengaduan kami. Apa yang bisa kami
                                                bantu?</p>
                                        </div>
                                        <div class="message-info text-muted small">09:30 • Admin Support</div>
                                    </div>
                                </div>
                            </div>

                            <!-- User Message -->
                            <div class="chat-message user-message mb-3">
                                <div class="d-flex flex-row-reverse">
                                    <div class="avatar ms-2 align-self-end">
                                        <img src="/api/placeholder/32/32" alt="User Avatar" class="rounded-circle"
                                            width="32" height="32">
                                    </div>
                                    <div>
                                        <div class="message bg-primary text-white rounded p-3 mb-1 shadow-sm">
                                            <p class="mb-0">Saya ingin melaporkan tentang masalah kebocoran pipa air di
                                                depan rumah saya.</p>
                                        </div>
                                        <div class="message-info text-muted small text-end">09:32 • Terkirim</div>
                                    </div>
                                </div>
                            </div>

                            <!-- Admin Message with Image -->
                            <div class="chat-message admin-message mb-3">
                                <div class="d-flex">
                                    <div class="avatar me-2 align-self-end">
                                        <img src="/api/placeholder/32/32" alt="Admin Avatar" class="rounded-circle"
                                            width="32" height="32">
                                    </div>
                                    <div>
                                        <div class="message bg-light rounded p-3 mb-1 shadow-sm">
                                            <p>Baik, terima kasih atas laporannya. Bisa tolong kirimkan alamat lengkap dan
                                                foto kebocoran tersebut?</p>
                                        </div>
                                        <div class="message-info text-muted small">09:35 • Admin Support</div>
                                    </div>
                                </div>
                            </div>

                            <!-- User Message with Image -->
                            <div class="chat-message user-message mb-3">
                                <div class="d-flex flex-row-reverse">
                                    <div class="avatar ms-2 align-self-end">
                                        <img src="/api/placeholder/32/32" alt="User Avatar" class="rounded-circle"
                                            width="32" height="32">
                                    </div>
                                    <div>
                                        <div class="message bg-primary text-white rounded p-3 mb-1 shadow-sm">
                                            <p>Alamat saya di Jalan Merdeka No. 123, RT 05/RW 02. Berikut foto kebocoran
                                                pipanya:</p>
                                            <div class="message-image mt-2">
                                                <img src="/api/placeholder/250/150" alt="Foto Kebocoran"
                                                    class="img-fluid rounded">
                                            </div>
                                        </div>
                                        <div class="message-info text-muted small text-end">09:40 • Terkirim</div>
                                    </div>
                                </div>
                            </div>

                            <!-- Admin Message -->
                            <div class="chat-message admin-message mb-3">
                                <div class="d-flex">
                                    <div class="avatar me-2 align-self-end">
                                        <img src="/api/placeholder/32/32" alt="Admin Avatar" class="rounded-circle"
                                            width="32" height="32">
                                    </div>
                                    <div>
                                        <div class="message bg-light rounded p-3 mb-1 shadow-sm">
                                            <p class="mb-0">Terima kasih atas informasinya. Kami akan mengirimkan tim
                                                teknisi ke lokasi tersebut dalam waktu 24 jam ke depan. Pengaduan Anda sudah
                                                kami catat dengan nomor P-2025-078.</p>
                                        </div>
                                        <div class="message-info text-muted small">09:45 • Admin Support</div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Typing indicator (optional) -->
                        <div class="typing-indicator px-4 py-2 border-top d-none">
                            <div class="d-flex align-items-center text-muted small">
                                <div class="spinner-grow spinner-grow-sm me-2" role="status"></div>
                                Admin sedang mengetik...
                            </div>
                        </div>

                        <!-- Chat Input Area -->
                        <div class="chat-input-area p-3 border-top">
                            <form id="chat-form" class="mb-0">
                                <div class="input-group">
                                    <input type="text" class="form-control" id="message-input"
                                        placeholder="Tanggapi..." autocomplete="off">
                                    <button type="button" class="btn btn-outline-secondary position-relative"
                                        id="attach-image-btn">
                                        <i class="fas fa-image"></i>
                                        <input type="file"
                                            class="position-absolute top-0 start-0 w-100 h-100 opacity-0"
                                            style="cursor: pointer;" accept="image/*">
                                    </button>
                                    <button type="submit" class="btn btn-danger">
                                        <i class="fas fa-paper-plane me-1"></i> Kirim
                                    </button>
                                </div>
                                <div id="image-preview" class="mt-2 d-none">
                                    <div class="position-relative d-inline-block">
                                        <img src="" alt="Preview" height="60" class="rounded border">
                                        <button type="button"
                                            class="btn btn-sm btn-danger position-absolute top-0 end-0 rounded-circle"
                                            style="margin-top: -10px; margin-right: -10px; width: 24px; height: 24px; padding: 0; font-size: 12px;">
                                            <i class="fas fa-times"></i>
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
