<?php
/**
 * Pie de página común: cierre del contenido principal y carga de scripts.
 */
?>
                </div>
            </main>
            <footer class="py-4 bg-light mt-auto">
                <div class="container-fluid px-4">
                    <div class="d-flex align-items-center justify-content-between small">
                        <div class="text-muted">BookManager &copy; <?= date('Y') ?> · Darlis Vargas Ramírez</div>
                        <div class="text-muted">Programación Web · ITLA</div>
                    </div>
                </div>
            </footer>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
    <script src="<?= $baseUrl ?>assets/js/scripts.js"></script>
</body>
</html>