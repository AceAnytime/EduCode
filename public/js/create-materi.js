function showFileName(input) {
    const fileLabel = document.getElementById('fileLabel');
    const deleteBtn = document.getElementById('deleteFileBtn');
    if (input.files && input.files[0]) {
        fileLabel.innerHTML = '<svg width="48" height="48" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" style="margin-bottom: 8px;"><path d="M14,2H6A2,2 0 0,0 4,4V20A2,2 0 0,0 6,22H18A2,2 0 0,0 20,20V8L14,2M18,20H6V4H13V9H18V20Z" fill="#4caf50"/></svg><div style="text-align: center;"><div style="font-weight: 600; margin-bottom: 4px; color: #4caf50;">' + input.files[0].name + '</div><div style="font-size: 14px; opacity: 0.7;">File berhasil dipilih</div></div>';
        deleteBtn.style.display = 'flex';
    } else {
        fileLabel.innerHTML = '<svg width="48" height="48" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" style="margin-bottom: 8px;"><path d="M14,2H6A2,2 0 0,0 4,4V20A2,2 0 0,0 6,22H18A2,2 0 0,0 20,20V8L14,2M18,20H6V4H13V9H18V20Z" fill="#64748b"/></svg><div style="text-align: center;"><div style="font-weight: 600; margin-bottom: 4px;">Pilih file materi</div><div style="font-size: 14px; opacity: 0.7;">atau seret & lepas file di sini</div></div>';
        deleteBtn.style.display = 'none';
    }
}

function deleteFile() {
    const fileInput = document.getElementById('file');
    const fileLabel = document.getElementById('fileLabel');
    const deleteBtn = document.getElementById('deleteFileBtn');

    // Clear the file input
    fileInput.value = '';
    fileLabel.innerHTML = '<svg width="48" height="48" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" style="margin-bottom: 8px;"><path d="M14,2H6A2,2 0 0,0 4,4V20A2,2 0 0,0 6,22H18A2,2 0 0,0 20,20V8L14,2M18,20H6V4H13V9H18V20Z" fill="#64748b"/></svg><div style="text-align: center;"><div style="font-weight: 600; margin-bottom: 4px;">Pilih file materi</div><div style="font-size: 14px; opacity: 0.7;">atau seret & lepas file di sini</div></div>';
    deleteBtn.style.display = 'none';
}

// Drag and Drop functionality
document.addEventListener('DOMContentLoaded', function() {
    const fileBox = document.querySelector('.file-box');
    const fileInput = document.getElementById('file');

    if (fileBox && fileInput) {
        fileBox.addEventListener('dragover', (e) => {
            e.preventDefault();
            fileBox.classList.add('dragover');
        });

        fileBox.addEventListener('dragleave', (e) => {
            e.preventDefault();
            fileBox.classList.remove('dragover');
        });

        fileBox.addEventListener('drop', (e) => {
            e.preventDefault();
            fileBox.classList.remove('dragover');

            const files = e.dataTransfer.files;
            if (files.length > 0) {
                fileInput.files = files;
                showFileName(fileInput);
            }
        });
    }
});
