import os
from datetime import timedelta

import pymysql
from fastapi import FastAPI, HTTPException
from pymysql.cursors import DictCursor

app = FastAPI()


def get_conn():
    return pymysql.connect(
        host=os.environ["DB_HOST"],
        user=os.environ["DB_USER"],
        password=os.environ["DB_PASSWORD"],
        database=os.environ["DB_NAME"],
        charset="utf8mb4",
        cursorclass=DictCursor,
    )


def fmt_time(td: timedelta | None) -> str | None:
    """PyMySQL zwraca TIME jako timedelta -> zamieniamy na 'HH:MM'."""
    if td is None:
        return None
    total_min = int(td.total_seconds()) // 60
    sign = "-" if total_min < 0 else ""
    h, m = divmod(abs(total_min), 60)
    return f"{sign}{h:02d}:{m:02d}"


def serialize(row: dict) -> dict:
    return {
        "session": row["session"],
        "ses_name": row["ses_name"],
        "date": row["date"].isoformat() if row["date"] else None,
        "time": fmt_time(row["time"]),
        "time_shift": fmt_time(row["time_shift"]),
    }


@app.get("/next-race")
def next_race():
    conn = get_conn()
    try:
        with conn.cursor() as cur:
            # najbliższa sesja od dziś
            cur.execute(
                """
                SELECT year, round, name
                FROM f1_races
                WHERE date IS NOT NULL AND date >= CURDATE()
                ORDER BY date, time
                LIMIT 1
                """
            )
            first = cur.fetchone()
            if not first:
                raise HTTPException(status_code=404, detail="Brak nadchodzących wyścigów")

            # wszystkie sesje tego weekendu
            cur.execute(
                """
                SELECT session, ses_name, date, time, time_shift
                FROM f1_races
                WHERE year = %s AND round = %s
                ORDER BY date, time
                """,
                (first["year"], first["round"]),
            )
            sessions = [serialize(r) for r in cur.fetchall()]
    finally:
        conn.close()

    return {
        "year": first["year"],
        "round": first["round"],
        "name": first["name"],
        "sessions": sessions,
    }