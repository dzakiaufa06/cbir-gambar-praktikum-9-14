"""Compare three image pairs using cosine similarity."""

from pathlib import Path

from image_features import cosine_similarity, extract_file


ROOT = Path(__file__).parent / "dataset"
PAIRS = [
    ("senja_01.png", "senja_02.png", "senja mirip"),
    ("senja_01.png", "laut_01.png", "senja dan laut berbeda"),
    ("hutan_01.png", "bunga_01.png", "hutan dan bunga sama-sama hijau"),
]


if __name__ == "__main__":
    for left_name, right_name, note in PAIRS:
        score = cosine_similarity(extract_file(str(ROOT / left_name)), extract_file(str(ROOT / right_name)))
        print(f"{left_name:14} vs {right_name:14} = {score:.4f} ({score * 100:.2f}%) | {note}")

    same = cosine_similarity(extract_file(str(ROOT / "senja_01.png")), extract_file(str(ROOT / "senja_01.png")))
    print(f"Gambar dengan dirinya sendiri = {same:.4f} ({same * 100:.2f}%)")
