#!/usr/bin/env python3
"""
CSV to HTML Embed Converter
Converts 1200 FAQ entries to JavaScript array for HTML embed
"""

import csv
import json
import re

def parse_malformed_csv(csv_file):
    """Parse the malformed CSV file using regex patterns"""
    print(f"🔄 Reading CSV file: {csv_file}")
    
    with open(csv_file, 'r', encoding='utf-8') as f:
        lines = f.readlines()
    
    # Skip header
    lines = lines[1:]
    faq_data = []
    loaded_count = 0
    skipped_count = 0
    
    for line_num, line in enumerate(lines, 2):
        line = line.strip()
        if not line:
            continue
            
        # Parse format with multiple quote endings
        if line.startswith('"'):
            # Handle different ending patterns
            if line.endswith('"""'):
                content = line[1:-3]  # Remove opening " and closing """
            elif line.endswith('""'):
                content = line[1:-2]  # Remove opening " and closing ""
            elif line.endswith('"'):
                content = line[1:-1]  # Remove opening and closing "
            else:
                skipped_count += 1
                continue
            
            # Find the last occurrence of ,"" which separates question from answer
            answer_pos = content.rfind(',""')
            if answer_pos == -1:
                skipped_count += 1
                continue
            
            before_answer = content[:answer_pos]
            answer_part = content[answer_pos + 3:]  # Remove ,"" prefix
            
            # Find first comma to separate ID from question
            first_comma = before_answer.find(',')
            if first_comma == -1:
                skipped_count += 1
                continue
            
            id_part = before_answer[:first_comma].strip()
            question_part = before_answer[first_comma + 1:].strip()
            
            if question_part and answer_part:
                faq_data.append({
                    'id': id_part,
                    'question': question_part,
                    'answer': answer_part.strip()
                })
                loaded_count += 1
            else:
                # Debug: Print problematic entries
                print(f"Warning: Missing question or answer at line {line_num + 1}")
                print(f"  Question: '{question_part[:50] if question_part else 'EMPTY'}...'")
                print(f"  Answer: '{answer_part[:50] if answer_part else 'EMPTY'}...'")
                skipped_count += 1
        else:
            skipped_count += 1
    
    print(f"✅ Loaded {loaded_count} FAQ entries")
    print(f"⚠️ Skipped {skipped_count} lines")
    print(f"📊 Success rate: {loaded_count}/{len(lines)} = {(loaded_count/len(lines)*100):.1f}%")
    
    return faq_data

def escape_js_string(text):
    """Escape string for JavaScript"""
    # Replace problematic characters
    text = text.replace('\\', '\\\\')
    text = text.replace('"', '\\"')
    text = text.replace('\n', '\\n')
    text = text.replace('\r', '\\r')
    text = text.replace('\t', '\\t')
    return text

def generate_js_array(faq_data):
    """Generate JavaScript array from FAQ data"""
    js_lines = ["        const ujdihFaqData = ["]
    
    for i, faq in enumerate(faq_data):
        comma = "," if i < len(faq_data) - 1 else ""
        js_lines.append(f"            {{")
        js_lines.append(f"                id: {faq['id']},")
        js_lines.append(f"                question: \"{escape_js_string(faq['question'])}\",")
        js_lines.append(f"                answer: \"{escape_js_string(faq['answer'])}\"")
        js_lines.append(f"            }}{comma}")
    
    js_lines.append("        ];")
    return "\n".join(js_lines)

def update_embed_html(template_file, output_file, faq_data):
    """Update HTML embed file with FAQ data"""
    print(f"🔄 Reading template: {template_file}")
    
    with open(template_file, 'r', encoding='utf-8') as f:
        content = f.read()
    
    # Generate JavaScript array
    js_array = generate_js_array(faq_data)
    
    # Replace the sample FAQ data
    old_pattern = r'const ujdihFaqData = \[.*?\];'
    new_content = re.sub(old_pattern, js_array, content, flags=re.DOTALL)
    
    # Write to output file
    with open(output_file, 'w', encoding='utf-8') as f:
        f.write(new_content)
    
    print(f"✅ Updated embed file: {output_file}")
    print(f"📊 Total FAQ entries: {len(faq_data)}")

def main():
    print("🚀 CSV to HTML Embed Converter")
    print("=" * 50)
    
    # File paths
    csv_file = "faq_ujdih_bpk_sultra_fix.csv"
    template_file = "chatbot-embed.html"
    output_file = "chatbot-embed-full.html"
    
    try:
        # Parse CSV
        faq_data = parse_malformed_csv(csv_file)
        
        if not faq_data:
            print("❌ No FAQ data loaded!")
            return
        
        # Update HTML embed
        update_embed_html(template_file, output_file, faq_data)
        
        print("\n🎉 Conversion completed successfully!")
        print(f"📁 Output file: {output_file}")
        print(f"📊 FAQ entries: {len(faq_data)}")
        print("\n📋 Next steps:")
        print("1. Copy content from chatbot-embed-full.html")
        print("2. Paste into WordPress page/post as HTML")
        print("3. Publish and test chatbot")
        
    except FileNotFoundError as e:
        print(f"❌ File not found: {e}")
    except Exception as e:
        print(f"❌ Error: {e}")

if __name__ == "__main__":
    main()
