"""Create the feature JSON consumed by the Laravel demo seeder."""

import json
from pathlib import Path

from image_features import extract_file


root = Path(__file__).parent
items = []
for path in sorted((root / "dataset").glob("*.png")):
    features = extract_file(str(path))
    items.append({"file": path.name, "features": [round(float(value), 6) for value in features]})

output = root.parent / "database" / "seeders" / "features.json"
output.parent.mkdir(parents=True, exist_ok=True)
output.write_text(json.dumps(items, ensure_ascii=False, separators=(",", ":")), encoding="utf-8")
print(f"Tersimpan {len(items)} gambar, {len(items[0]['features'])} fitur per gambar -> {output}")
