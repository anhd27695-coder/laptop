import re

# Read the corrupted file
with open('resources/views/admin/products/edit.blade.php', 'r', encoding='utf-8', errors='ignore') as f:
    content = f.read()

# Find the position where the script section starts (usually after the last </div> or </form>)
# We'll search for common patterns before the script section

# Try to find where the corrupted script starts
# Look for patterns like "deleteImage" or malformed script tags
corrupted_patterns = [
    r'@push\(.*?scripts.*?\).*?deleteImage.*?@endpush',
    r'<script>.*?deleteImage.*?</script>',
    r'function\s+deleteImage.*?}',
]

# Find the last occurrence of </form> or </div> before the corrupted section
last_form_pos = content.rfind('</form>')
last_div_pos = content.rfind('</div>')
cut_position = max(last_form_pos, last_div_pos)

# If we found a position, cut there
if cut_position > 0:
    # Find the next line after the closing tag
    next_newline = content.find('\n', cut_position)
    if next_newline > 0:
        clean_content = content[:next_newline + 1]
    else:
        clean_content = content[:cut_position + 7]  # </form> or </div> length
    
    # Add the closing section tag if missing
    if '@endsection' not in clean_content[-100:]:
        clean_content += '\n@endsection\n'
    
    print(f"Cut at position: {cut_position}")
    print(f"Original length: {len(content)}")
    print(f"New length: {len(clean_content)}")
    print(f"\nLast 200 chars of clean content:")
    print(clean_content[-200:])
    
    # Save to a new file for review
    with open('resources/views/admin/products/edit.blade.php.clean', 'w', encoding='utf-8') as f:
        f.write(clean_content)
    
    print("\n✅ Clean file saved to: edit.blade.php.clean")
    print("Please review it before replacing the original file")
else:
    print("❌ Could not find a safe cut position")
