import json

transcript_path = r"C:\Users\ghali\.gemini\antigravity\brain\e1bc0398-619a-41da-8a46-abd5f8ce65f5\.system_generated\logs\transcript.jsonl"
with open(transcript_path, "r", encoding="utf-8") as f:
    for line in f:
        try:
            data = json.loads(line)
            content = data.get("content", "")
            if "sebelum Fase 4" in content or "Fase 4" in content:
                print(f"Step {data['step_index']} ({data.get('source')}): {content[:200]}")
        except Exception:
            pass
