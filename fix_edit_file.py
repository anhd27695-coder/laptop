import os

# Read the clean file
with open('resources/views/admin/products/edit.blade.php.clean', 'r', encoding='utf-8') as f:
    content = f.read()

# Remove @endsection if it exists at the end
content = content.rstrip()
if content.endswith('@endsection'):
    content = content[:-11].rstrip()

# Add the correct script section
script_section = """
@push('scripts')
<script>
// Preview gallery images
const galleryInput = document.getElementById('galleryInput');
if (galleryInput) {
    galleryInput.addEventListener('change', function(e) {
        const preview = document.getElementById('imagePreview');
        preview.innerHTML = '';
        
        if (this.files.length > 0) {
            preview.classList.remove('hidden');
            Array.from(this.files).forEach((file, index) => {
                const reader = new FileReader();
                reader.onload = function(e) {
                    const div = document.createElement('div');
                    div.className = 'relative';
                    div.innerHTML = `
                        <img src="${e.target.result}" class="w-full aspect-square object-cover rounded-lg border-2 border-blue-200">
                        <div class="absolute bottom-2 left-2 bg-black/60 text-white px-2 py-1 rounded text-xs">Mới</div>
                    `;
                    preview.appendChild(div);
                };
                reader.readAsDataURL(file);
            });
        } else {
            preview.classList.add('hidden');
        }
    });
}

// Delete image function
function deleteImage(imageId) {
    if (!confirm('Bạn có chắc muốn xóa ảnh này?')) return;
    
    fetch(`/admin/products/images/${imageId}`, {
        method: 'DELETE',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Accept': 'application/json'
        }
    })
    .then(r => r.json())
    .then(d => {
        if (d.success) {
            location.reload();
        }
    })
    .catch(e => alert('Lỗi khi xóa ảnh'));
}
</script>
@endpush

@endsection
"""

# Combine
final_content = content + '\n' + script_section

# Backup original file
os.rename('resources/views/admin/products/edit.blade.php', 
          'resources/views/admin/products/edit.blade.php.corrupted')

# Write the fixed file
with open('resources/views/admin/products/edit.blade.php', 'w', encoding='utf-8') as f:
    f.write(final_content)

print("✅ File has been fixed!")
print("📁 Original corrupted file backed up as: edit.blade.php.corrupted")
print("📄 New clean file created: edit.blade.php")
print(f"📊 Final file size: {len(final_content)} characters")
