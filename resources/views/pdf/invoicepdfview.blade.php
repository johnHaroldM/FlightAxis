<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4>Invoice Viewer</h4>
        <a href="{{ $pdfPath }}" download="{{ $fileName }}" class="btn btn-primary">
            <i class="bi bi-download me-1"></i> Download PDF
        </a>
    </div>

    <div class="border rounded shadow-sm" style="height: 85vh;">
        <iframe 
            src="{{ $pdfPath }}" 
            style="width: 100%; height: 100%; border: none; transition: all 0.3s ease; opacity: 0; transform: translateY(20px);" 
            onload="this.style.opacity='1'; this.style.transform='translateY(0)';">
        </iframe>
    </div>
</div>