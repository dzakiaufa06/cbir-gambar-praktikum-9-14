"""HSV color histogram utilities shared by the CLI and Flask API."""

import cv2
import numpy as np


def extract_features(image_bytes: bytes) -> tuple[np.ndarray, tuple[int, int, int]]:
    """Return a normalized 512-bin HSV histogram and original BGR dimensions."""
    encoded = np.frombuffer(image_bytes, dtype=np.uint8)
    image = cv2.imdecode(encoded, cv2.IMREAD_COLOR)
    if image is None:
        raise ValueError("File bukan gambar yang valid.")

    original_dimensions = image.shape
    image = cv2.resize(image, (256, 256), interpolation=cv2.INTER_AREA)
    hsv = cv2.cvtColor(image, cv2.COLOR_BGR2HSV)
    histogram = cv2.calcHist(
        [hsv], [0, 1, 2], None, [8, 8, 8], [0, 180, 0, 256, 0, 256]
    )
    total = float(histogram.sum())
    if total <= 0:
        raise ValueError("Histogram gambar kosong.")

    features = (histogram.flatten() / total).astype(np.float32)
    return features, original_dimensions


def extract_file(path: str) -> np.ndarray:
    with open(path, "rb") as image_file:
        features, _ = extract_features(image_file.read())
    return features


def cosine_similarity(a: np.ndarray, b: np.ndarray) -> float:
    denominator = float(np.linalg.norm(a) * np.linalg.norm(b))
    if denominator == 0:
        return 0.0
    return float(np.dot(a, b) / denominator)
