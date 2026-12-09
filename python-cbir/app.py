"""Flask API for extracting 512-bin HSV image features."""

from flask import Flask, jsonify, request

from image_features import extract_features

app = Flask(__name__)
app.config["MAX_CONTENT_LENGTH"] = 2 * 1024 * 1024


@app.get("/")
def health_check():
    return jsonify(message="Server CBIR Python berjalan", success=True)


@app.post("/extract")
def extract():
    uploaded = request.files.get("image")
    if uploaded is None:
        return jsonify(message="File dengan nama 'image' tidak ditemukan", success=False), 400

    if not uploaded.filename:
        return jsonify(message="Nama file kosong", success=False), 400

    try:
        features, _ = extract_features(uploaded.read())
    except ValueError as error:
        return jsonify(message=str(error), success=False), 400

    return jsonify(
        dimensions=int(features.size),
        features=[round(float(value), 6) for value in features],
        success=True,
    )


@app.errorhandler(413)
def file_too_large(_error):
    return jsonify(message="Ukuran gambar maksimal 2 MB", success=False), 413


if __name__ == "__main__":
    app.run(host="127.0.0.1", port=5000, debug=True)
