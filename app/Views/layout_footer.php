</div>

<footer class="mt-5 mb-3 text-center text-muted small">
    <p class="mb-1">
        Created with love by <strong>H.DAERUBI HILMI,S.Kom</strong>
    </p>
    <p class="fst-italic opacity-75">
        "ALLAHUMA BARRIK LANA FI UMRINA"
    </p>
    <p>&copy; <?php echo date('Y'); ?> Sistem Pendataan Bantuan Digital Desa</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<!-- Image Viewer Modal (Z-Index Fixed) -->
<div class="modal fade" id="imageViewerModal" tabindex="-1" aria-hidden="true" style="z-index: 10000;">
    <div class="modal-dialog modal-dialog-centered modal-xl">
        <div class="modal-content bg-transparent border-0 shadow-none">
            <div class="modal-header border-0 p-0 mb-2">
                <h5 class="modal-title text-white flex-grow-1 ms-2" id="viewerCaption"></h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-0 text-center">
                <div id="viewerLoader" class="text-white mb-3 d-none">
                    <div class="spinner-border" role="status"></div>
                </div>
                <div id="pdfViewer" class="d-none" style="height: 80vh;">
                    <iframe src="" width="100%" height="100%" frameborder="0" style="border-radius: 8px; background: #fff;"></iframe>
                </div>
                <img src="" id="viewerImage" class="img-fluid rounded border border-white border-2 shadow-lg d-none" style="max-height: 85vh; object-fit: contain; background: #000;">
            </div>
            <!-- Viewer Controls -->
            <div id="viewerControls" class="modal-footer border-0 justify-content-center gap-2 d-none">
                <button type="button" class="btn btn-sm btn-outline-light rounded-pill px-3" onclick="viewerCropper.rotate(-90)"><i class="fas fa-undo me-1"></i> Putar -90°</button>
                <button type="button" class="btn btn-sm btn-outline-light rounded-pill px-3" onclick="viewerCropper.rotate(90)"><i class="fas fa-redo me-1"></i> Putar +90°</button>
                <button type="button" class="btn btn-sm btn-outline-light rounded-pill px-3" id="btnFlipH"><i class="fas fa-arrows-alt-h me-1"></i> Balik H</button>
                <button type="button" class="btn btn-sm btn-outline-light rounded-pill px-3" id="btnFlipV"><i class="fas fa-arrows-alt-v me-1"></i> Balik V</button>
                <button type="button" class="btn btn-sm btn-light rounded-pill px-3" id="btnReset"><i class="fas fa-sync-alt me-1"></i> Reset</button>
            </div>
        </div>
    </div>
</div>

<!-- Mobile Bridge (Capacitor/Native Features) -->
<script src="assets/js/mobile.bundle.js"></script>
<script>
    let viewerCropper;
    let flipH = 1, flipV = 1;
    let isModalShown = false;
    let isImageLoaded = false;

    document.addEventListener('DOMContentLoaded', function() {
        const imageViewerElement = document.getElementById('imageViewerModal');
        if (!imageViewerElement) return;

        const viewerModal = new bootstrap.Modal(imageViewerElement);
        const viewerImage = document.getElementById('viewerImage');
        const pdfViewer = document.getElementById('pdfViewer');
        const pdfIframe = pdfViewer.querySelector('iframe');
        const viewerCaption = document.getElementById('viewerCaption');
        const viewerLoader = document.getElementById('viewerLoader');
        
        // Listener for Open
        document.addEventListener('click', function(e) {
            const target = e.target.closest('.img-viewer, .pdf-viewer');
            if (!target) return;
            
            e.preventDefault();
            const src = target.src || target.href || target.getAttribute('data-src');
            const caption = target.getAttribute('data-caption') || target.alt || 'Pratinjau';
            const isPdf = src.toLowerCase().endsWith('.pdf') || target.classList.contains('pdf-viewer');
            
            if (src) {
                // Reset Flags
                isModalShown = false;
                isImageLoaded = false;
                
                viewerLoader.classList.remove('d-none');
                viewerCaption.innerText = caption;
                
                if (isPdf) {
                    viewerImage.classList.add('d-none');
                    pdfViewer.classList.remove('d-none');
                    pdfIframe.src = src;
                    viewerLoader.classList.add('d-none');
                    document.getElementById('viewerControls').classList.add('d-none');
                } else {
                    pdfViewer.classList.add('d-none');
                    viewerImage.classList.remove('d-none');
                    viewerImage.src = ''; 
                    
                    // Set up onload BEFORE src
                    viewerImage.onload = () => {
                        viewerLoader.classList.add('d-none');
                        isImageLoaded = true;
                        tryInitCropper();
                    };
                    
                    viewerImage.src = src;
                }
                viewerModal.show();
            }
        });

        // Modal Events
        imageViewerElement.addEventListener('shown.bs.modal', function() {
            isModalShown = true;
            tryInitCropper();
        });

        imageViewerElement.addEventListener('hidden.bs.modal', function () {
            isModalShown = false;
            isImageLoaded = false;
            if (viewerCropper) {
                viewerCropper.destroy();
                viewerCropper = null;
            }
            document.getElementById('viewerControls').classList.add('d-none');
            flipH = 1; flipV = 1;
            pdfIframe.src = '';
            viewerImage.src = '';
        });

        function tryInitCropper() {
            // Only init if Modal is fully SHOWN and Image is LOADED and not pending
            if (isModalShown && isImageLoaded && !viewerCropper && !pdfViewer.classList.contains('d-none') === false) {
                initViewerCropper();
            }
        }

        function initViewerCropper() {
            if (viewerCropper) viewerCropper.destroy();
            viewerCropper = new Cropper(viewerImage, {
                dragMode: 'move',
                viewMode: 1, // Restrict to canvas
                autoCropArea: 1,
                restore: false,
                guides: false,
                center: false,
                highlight: false,
                cropBoxMovable: false,
                cropBoxResizable: false,
                toggleDragModeOnDblclick: false,
                background: false,
                ready() {
                    document.getElementById('viewerControls').classList.remove('d-none');
                }
            });
        }

        document.getElementById('btnFlipH').addEventListener('click', function() {
            if(viewerCropper) {
                flipH = flipH === 1 ? -1 : 1;
                viewerCropper.scaleX(flipH);
            }
        });

        document.getElementById('btnFlipV').addEventListener('click', function() {
             if(viewerCropper) {
                flipV = flipV === 1 ? -1 : 1;
                viewerCropper.scaleY(flipV);
             }
        });

        document.getElementById('btnReset').addEventListener('click', function() {
             if(viewerCropper) {
                viewerCropper.reset();
                flipH = 1; flipV = 1;
             }
        });
    });
</script>
</body>

</html>
