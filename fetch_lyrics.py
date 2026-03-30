import lyricsgenius
import mysql.connector
import time
import sys

# ===== НАСТРОЙКИ =====
GENIUS_TOKEN = "vBTLgqSgtL2Z6aqZ14xTu2HmKmQPxyJPEDMqJddZ7BiWLSuSVveKJMU1YtaOUyCT"

DB_HOST = "127.0.0.1"
DB_USER = "root"
DB_PASS = ""
DB_NAME = "conzone"
# ====================

print("Подключение к базе данных...")

try:
    # Подключаемся к БД
    db = mysql.connector.connect(
        host=DB_HOST,
        user=DB_USER,
        password=DB_PASS,
        database=DB_NAME,
        use_pure=True  # добавляем для совместимости
    )
    cursor = db.cursor()
    print("✅ Подключение к БД успешно!")
except Exception as e:
    print(f"❌ Ошибка подключения к БД: {e}")
    print("\nПроверьте:")
    print("1. Запущен ли MySQL в XAMPP/OpenServer?")
    print("2. Правильное ли имя базы данных? (должно быть 'conzone')")
    sys.exit(1)

# Инициализируем Genius
print("Подключение к Genius API...")
genius = lyricsgenius.Genius(GENIUS_TOKEN)
genius.remove_section_headers = True
genius.skip_non_songs = True
genius.verbose = False
print("✅ Genius API готов")

# Получаем все треки, у которых нет текста
print("\nПоиск треков без текста...")
cursor.execute("""
    SELECT t.id, t.title, ar.name 
    FROM tracks t
    JOIN albums a ON t.album_id = a.id
    JOIN artists ar ON a.artist_id = ar.id
    WHERE t.lyrics = '' OR t.lyrics IS NULL
""")
tracks = cursor.fetchall()

print(f"Найдено треков без текста: {len(tracks)}")
print("=" * 50)

for track_id, title, artist in tracks:
    print(f"\n🔍 Ищу: {artist} - {title}")
    
    try:
        song = genius.search_song(title, artist)
        
        if song and song.lyrics:
            # Очищаем текст от лишнего
            lyrics = song.lyrics
            
            # Удаляем стандартные подписи
            remove_texts = [
                "You might also like",
                "See Kanye West Live",
                "Get tickets as low as $86",
                "Lyrics powered by www.musixmatch.com",
                "Embed"
            ]
            for txt in remove_texts:
                lyrics = lyrics.replace(txt, "")
            
            lyrics = lyrics.strip()
            
            # Экранируем кавычки для SQL
            lyrics_escaped = lyrics.replace("'", "''")
            
            # Обновляем БД
            cursor.execute(f"UPDATE tracks SET lyrics = '{lyrics_escaped}' WHERE id = {track_id}")
            db.commit()
            print(f"✅ Текст добавлен для {title}")
            
        else:
            print(f"❌ Не найден текст для {title}")
            
    except Exception as e:
        print(f"⚠️ Ошибка при поиске {title}: {e}")
    
    # Пауза, чтобы не превысить лимиты API
    time.sleep(1)

print("\n" + "=" * 50)
print("✅ Готово! Все тексты обработаны.")

cursor.close()
db.close()