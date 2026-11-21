import json

transcript_path = r"C:\Users\ghali\.gemini\antigravity\brain\e1bc0398-619a-41da-8a46-abd5f8ce65f5\.system_generated\logs\transcript.jsonl"
with open(transcript_path, "r", encoding="utf-8") as f:
    for line in f:
        try:
            data = json.loads(line)
            if data.get("source") == "USER_EXPLICIT":
                print(f"Step {data.get('step_index')}: {data.get('content')}")
        except Exception:
            pass
