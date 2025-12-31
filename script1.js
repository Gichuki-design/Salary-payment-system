
        // Photo upload functionality
        document.getElementById('photoUploadArea').addEventListener('click', function() {
            document.getElementById('passportPhoto').click();
        });
        
        document.getElementById('passportPhoto').addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    const preview = document.getElementById('photoPreview');
                    const prompt = document.getElementById('uploadPrompt');
                    
                    preview.src = e.target.result;
                    preview.style.display = 'block';
                    prompt.style.display = 'none';
                };
                reader.readAsDataURL(file);
            }
        });
        
        // Allow drag and drop for photo upload
       