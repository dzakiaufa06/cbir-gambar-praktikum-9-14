"""Show dimensions, 512-bin count and normalized HSV histogram for one image."""

from pathlib import Path

import cv2

from image_features import extract_features


if __name__ == "__main__":
    image_path = Path(__file__).parent / "dataset" / "senja_01.png"
    image = cv2.imread(str(image_path))
    if image is None:
        raise SystemExit(f"Gagal membaca: {image_path}")
    with image_path.open("rb") as image_file:
        features, dimensions = extract_features(image_file.read())

    print(f"File gambar       : {image_path.name}")
    print(f"Ukuran asli       : {dimensions}")
    print(f"Jumlah fitur      : {len(features)}")
    print(f"Total nilai fitur : {features.sum():.6f}")
    print("10 fitur pertama :", [round(float(value), 6) for value in features[:10]])
