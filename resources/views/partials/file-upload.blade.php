<button type="button" class="upload-btn" onclick="document.getElementById('fileUpload').click()">
    <i class="ti ti-paperclip" style="font-size:12px;"></i>
    Upload File
</button>

<input type="file" id="fileUpload" accept=".txt,.doc,.docx,.pdf" hidden>

<span id="fileName" class="file-name-chip"></span>

<script>
    document.addEventListener('DOMContentLoaded', () => {

        const upload = document.getElementById('fileUpload');

        if (!upload) return;

        upload.addEventListener('change', async function (e) {

            const file = e.target.files[0];

            if (!file) return;

            const fileNameEl = document.getElementById('fileName');
            fileNameEl.innerText = file.name;
            fileNameEl.style.display = 'inline-flex';

            const formData = new FormData();
            formData.append('file', file);

            try {

                const response = await fetch('/extract-text', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN':
                            '{{ csrf_token() }}'
                    },
                    body: formData
                });

                const data = await response.json();

                if (data.success) {

                    document.getElementById('inputText').value =
                        data.text;
                } else {
                    alert(data.message || 'Failed to read file');
                }

            } catch (error) {

                console.error(error);
                alert('Failed to read file');
            }
        });

    });
</script>