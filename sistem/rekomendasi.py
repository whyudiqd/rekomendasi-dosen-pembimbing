# sistem/rekomendasi.py

import re
import numpy as np
from sklearn.feature_extraction.text import TfidfVectorizer
from sklearn.metrics.pairwise import cosine_similarity
from Sastrawi.Stemmer.StemmerFactory import StemmerFactory
from Sastrawi.StopWordRemover.StopWordRemoverFactory import StopWordRemoverFactory

# --- NLP Preprocessing ---
factory_stemmer = StemmerFactory()
stemmer = factory_stemmer.create_stemmer()

factory_stopword = StopWordRemoverFactory()
stopword = factory_stopword.create_stop_word_remover()

def preprocess(text):
    # Case folding
    text = text.lower()
    # Hilangkan karakter non-alfabet
    text = re.sub(r'[^a-zA-Z\s]', '', text)
    # Hilangkan stopword
    text = stopword.remove(text)
    # Stemming
    text = stemmer.stem(text)
    return text

# --- Fungsi Rekomendasi ---
def rekomendasi_dosen(input_judul, input_abstrak, data_dosen):
    """
    input_judul   : str -> judul skripsi mahasiswa
    input_abstrak : str -> abstrak skripsi mahasiswa
    data_dosen    : list of dict -> [{ "nama": "Dosen A", "keahlian": "text mining machine learning" }, ...]

    return        : list of dict -> [{ "nama": "Dosen A", "skor": 0.75 }, ...]
    """

    # Gabungkan input mahasiswa
    input_text = f"{input_judul} {input_abstrak}"

    # Preprocessing teks mahasiswa dan dosen
    corpus = [preprocess(input_text)]
    dosen_names = []
    for d in data_dosen:
        corpus.append(preprocess(d["keahlian"]))
        dosen_names.append(d["nama"])

    # TF-IDF Vectorizer
    vectorizer = TfidfVectorizer()
    tfidf_matrix = vectorizer.fit_transform(corpus)

    # Hitung Cosine Similarity (mahasiswa vs semua dosen)
    similarity = cosine_similarity(tfidf_matrix[0:1], tfidf_matrix[1:]).flatten()

    # Ranking dosen
    # Ranking dosen
    hasil = []
    for i, skor in enumerate(similarity):
        hasil.append({
            "nama": dosen_names[i], 
            "skor": round(float(skor), 4),
            "original_index": i # Simpan indeks awal sebagai pemecah seri
        })

    # PERBAIKAN: Urutkan dengan compound key: 
    # 1. Skor (descending, menggunakan -x["skor"])
    # 2. Original Index (ascending, sebagai tie-breaker yang stabil)
    hasil = sorted(hasil, key=lambda x: (-x["skor"], x["original_index"]))
    
    # Bersihkan hasil dari indeks yang tidak diperlukan sebelum dikembalikan
    for h in hasil:
        del h['original_index'] 
        
    return hasil
