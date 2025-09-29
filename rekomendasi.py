import pandas as pd
import sys
import json
from sklearn.feature_extraction.text import TfidfVectorizer
from sklearn.metrics.pairwise import cosine_similarity
import os

# 1. Baca data CSV
base_dir = os.path.dirname(os.path.abspath(__file__))
csv_path = os.path.join(base_dir, 'kdrama.csv')
df = pd.read_csv(csv_path, encoding='latin1')

# Bersihkan spasi kolom dan isi kosong
df.columns = df.columns.str.strip()
df['Genre'] = df['Genre'].fillna('')
df['Synopsis'] = df['Synopsis'].fillna('')
df['Rating'] = df['Rating'].fillna(0)

# 2. Gabungkan fitur untuk TF-IDF
df['fitur_konten'] = df['Genre'] + ' ' + df['Synopsis'] + ' Rating:' + df['Rating'].astype(str)

# 3. Buat TF-IDF matrix
vectorizer = TfidfVectorizer(stop_words='english')
tfidf_matrix = vectorizer.fit_transform(df['fitur_konten'])

# Lowercase untuk pencocokan judul
df['Judul_lower'] = df['Judul'].str.lower()

# 4. Fungsi rekomendasi
def rekomendasi_drama(input_judul, min_rating=0, filter_genre="", jumlah_rekomendasi=3):
    input_judul_lower = input_judul.lower()

    if input_judul_lower not in df['Judul_lower'].values:
        return {"error": "Judul tidak ditemukan dalam dataset."}

    index_input = df[df['Judul_lower'] == input_judul_lower].index[0]
    cosine_sim = cosine_similarity(tfidf_matrix[index_input], tfidf_matrix).flatten()

    similar_indices = cosine_sim.argsort()[::-1]
    similar_indices = [i for i in similar_indices if i != index_input]

    rekomendasi = []
    for i in similar_indices:
        drama_genre = df['Genre'][i].lower()
        if float(df['Rating'][i]) >= min_rating:
            if filter_genre == "" or filter_genre in drama_genre:
                rekomendasi.append({
                    'judul': df['Judul'][i],
                    'genre': df['Genre'][i],
                    'rating': df['Rating'][i]
                })
        if len(rekomendasi) == jumlah_rekomendasi:
            break

    return {
        "input_judul": df['Judul'][index_input],
        "genre": df['Genre'][index_input],
        "rekomendasi": rekomendasi
    }

# 5. Main: ambil argumen dari PHP
if __name__ == '__main__':
    if len(sys.argv) < 4:
        print(json.dumps({"error": "Argumen judul, rating, dan genre dibutuhkan"}, ensure_ascii=False))
        sys.exit()

    input_user = sys.argv[1]
    try:
        input_rating = float(sys.argv[2])
    except ValueError:
        input_rating = 0.0

    input_genre = sys.argv[3].lower()

    hasil = rekomendasi_drama(input_user, min_rating=input_rating, filter_genre=input_genre)
    print(json.dumps(hasil, ensure_ascii=False))
