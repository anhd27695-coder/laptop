import re

# Read the file
with open('resources/views/admin/products/edit.blade.php', 'r', encoding='utf-8', errors='ignore') as f:
    content = f.read()

# Check if variant-manager is already included
if 'variant-manager' in content:
    print("✅ Variant manager already included!")
    exit(0)

# Find the position to insert (before @push or @endsection)
insert_marker = '@push'
if insert_marker not in content:
    insert_marker = '@endsection'

if insert_marker in content:
    # Find the position
    pos = content.find(insert_marker)
    
    # Insert the variant manager include
    variant_include = """
    {{-- Product Variants Manager --}}
    @include('admin.products.partials.variant-manager')

"""
    
    new_content = content[:pos] + variant_include + content[pos:]
    
    # Save the file
    with open('resources/views/admin/products/edit.blade.php', 'w', encoding='utf-8') as f:
        f.write(new_content)
    
    print("✅ Variant manager added successfully!")
    print(f"📍 Inserted before: {insert_marker}")
    print(f"📊 New file size: {len(new_content)} characters")
else:
    print("❌ Could not find insertion point")
    print("Please add manually before the closing tags")
