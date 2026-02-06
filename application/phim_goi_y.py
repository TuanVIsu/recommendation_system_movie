import pymysql
import pandas as pd
import re
from sklearn.feature_extraction.text import TfidfVectorizer
from sklearn.metrics.pairwise import cosine_similarity
import warnings

warnings.filterwarnings('ignore')

db_config = {
    'user': 'if0_41073549', 'password': 'mBWuH7Smcqo', 'host': 'sql205.infinityfree.com', 'database': 'if0_41073549_toithichphim',
    'port': 3306
}

def nlp_clean(text):
    if not text or text == 'nan': return ""
    text = str(text).lower() # Chuẩn hóa chữ thường
    text = re.sub(r'[^\w\s]', ' ', text) # Xóa ký tự đặc biệt
    text = re.sub(r'\d+', '', text) # Xóa số
    return " ".join(text.split()) # Tách từ cơ bản

def main():
    try:
        # Sử dụng cursor mặc định để tránh lỗi đọc nhầm tiêu đề
        conn = pymysql.connect(**db_config)
        query = "SELECT id, ten_phim, mo_ta FROM phim"
        
        # Đọc trực tiếp vào DataFrame
        df = pd.read_sql(query, conn)
        
        if len(df) == 0:
            print("❌ LỖI: Database trống!")
            return

        # Ép kiểu ID về số
        df['id'] = pd.to_numeric(df['id'], errors='coerce').fillna(0).astype(int)
        df = df[df['id'] > 0].reset_index(drop=True)

        print(f"✅ Đã nhận diện {len(df)} phim hợp lệ.")
        print(f"🎬 Kiểm tra phim đầu tiên: {df.loc[0, 'ten_phim']}")

        # TIỀN XỬ LÝ NLP
        df['content'] = (df['ten_phim'].astype(str) + " " + df['mo_ta'].astype(str)).apply(nlp_clean)

        # TF-IDF & STOPWORDS
        # Thêm các từ phổ biến vào list để lọc (Loại bỏ stopword)
        stop_words_vn = ['và', 'của', 'là', 'những', 'cái', 'phim', 'nội', 'dung']
        tfidf = TfidfVectorizer(stop_words=stop_words_vn, min_df=1)
        tfidf_matrix = tfidf.fit_transform(df['content'])
        
        # TÍNH COSINE SIMILARITY
        cosine_sim = cosine_similarity(tfidf_matrix, tfidf_matrix)

        cursor = conn.cursor()
        cursor.execute("SET FOREIGN_KEY_CHECKS=0")
        cursor.execute("TRUNCATE TABLE phim_goi_y")
        
        values = []
        for idx, row in df.iterrows():
            current_id = int(row['id'])
            # Lấy danh sách điểm tương đồng
            sim_scores = list(enumerate(cosine_sim[idx]))
            sim_scores = sorted(sim_scores, key=lambda x: x[1], reverse=True)
            
            # Lấy top phim (bỏ qua chính nó ở vị trí 0)
            for i, score in sim_scores[1:7]:
                similar_id = int(df.loc[i, 'id'])
                # Ngay cả khi score thấp vẫn lấy để demo web (Force data)
                values.append((current_id, similar_id, float(score) if score > 0 else 0.01))

        if values:
            sql = "INSERT INTO phim_goi_y (movie_id, similar_movie_id, score) VALUES (%s, %s, %s)"
            cursor.executemany(sql, values)
            conn.commit()
            print(f"🎉 THÀNH CÔNG! Đã lưu {len(values)} gợi ý Content-Based.")
        else:
            print("⚠️ Cảnh báo: Thuật toán không tìm thấy điểm chung.")

    except Exception as e:
        print(f"❌ LỖI: {e}")
    finally:
        if 'conn' in locals(): conn.close()

if __name__ == "__main__":
    main()