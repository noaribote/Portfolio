from __future__ import annotations

import email.utils
import json
import re
import time
import urllib.request
import xml.etree.ElementTree as ET
from datetime import datetime, timezone
from html import unescape
from pathlib import Path

FEEDS = (
    ("Journal du Hacker", "https://www.journalduhacker.net/rss"),
    ("Developpez.com", "https://www.developpez.com/index/rss"),
)
KEYWORDS = re.compile(
    r"\b(ia|intelligence artificielle|machine learning|deep learning|web|"
    r"développement|developpement|programmation|application|informatique|"
    r"faille|vulnérabil|cybersécurité|internet|base de données|database|"
    r"sql|nosql|backend|frontend|javascript|python|php|linux|open source)\b",
    re.IGNORECASE,
)
CACHE = Path(__file__).resolve().parents[2] / "data" / "cache" / "news.json"
CACHE_TTL = 15 * 60
MAX_AGE = 30 * 24 * 60 * 60
MAX_ITEMS = 60


def text(node: ET.Element, *names: str) -> str:
    for name in names:
        child = node.find(name)
        if child is not None and child.text:
            return unescape(re.sub(r"<[^>]+>", " ", child.text)).strip()
    return ""


def parse_date(value: str) -> datetime | None:
    if not value:
        return None
    try:
        parsed = email.utils.parsedate_to_datetime(value)
    except (TypeError, ValueError, OverflowError):
        try:
            parsed = datetime.fromisoformat(value.replace("Z", "+00:00"))
        except ValueError:
            return None
    if parsed.tzinfo is None:
        parsed = parsed.replace(tzinfo=timezone.utc)
    return parsed.astimezone(timezone.utc)


def fetch(feed_name: str, url: str) -> list[dict]:
    request = urllib.request.Request(url, headers={"User-Agent": "PortfolioNews/1.0 (RSS reader)"})
    with urllib.request.urlopen(request, timeout=10) as response:
        root = ET.fromstring(response.read(2_000_000))

    entries = root.findall(".//item") or root.findall(".//{http://purl.org/rss/1.0/}item")
    atom_ns = "{http://www.w3.org/2005/Atom}"
    if not entries:
        entries = root.findall(f".//{atom_ns}entry")

    articles = []
    now = datetime.now(timezone.utc)
    for entry in entries:
        title = text(entry, "title", f"{atom_ns}title", "{http://purl.org/rss/1.0/}title")
        description = text(entry, "description", "{http://purl.org/rss/1.0/modules/content/}encoded", f"{atom_ns}summary")
        link = text(entry, "link", "{http://purl.org/rss/1.0/}link")
        if not link:
            atom_link = entry.find(f"{atom_ns}link")
            link = atom_link.get("href", "") if atom_link is not None else ""
        date_value = text(entry, "pubDate", "{http://purl.org/dc/elements/1.1/}date", f"{atom_ns}published", f"{atom_ns}updated", "{http://purl.org/rss/1.0/}date")
        published = parse_date(date_value)
        if not title or not link or not published or (now - published).total_seconds() > MAX_AGE:
            continue
        if not KEYWORDS.search(f"{title} {description}"):
            continue
        articles.append({
            "title": title[:300], "description": description[:500], "url": link,
            "source": feed_name, "published": published.isoformat(),
            "timestamp": published.timestamp(),
        })
    return articles


def read_cache() -> tuple[list[dict], float]:
    try:
        data = json.loads(CACHE.read_text(encoding="utf-8"))
        return data.get("articles", []), float(data.get("fetched_at", 0))
    except (OSError, ValueError, AttributeError):
        return [], 0


def main() -> None:
    cached, fetched_at = read_cache()
    if cached and time.time() - fetched_at < CACHE_TTL:
        print(json.dumps(cached, ensure_ascii=False))
        return

    articles = []
    for name, url in FEEDS:
        try:
            articles.extend(fetch(name, url))
        except Exception:
            continue

    if articles:
        unique = {article["url"]: article for article in articles}
        articles = sorted(unique.values(), key=lambda article: article["timestamp"], reverse=True)[:MAX_ITEMS]
        try:
            CACHE.parent.mkdir(parents=True, exist_ok=True)
            CACHE.write_text(json.dumps({"fetched_at": time.time(), "articles": articles}, ensure_ascii=False), encoding="utf-8")
        except OSError:
            pass
    elif cached:
        articles = cached

    print(json.dumps(articles, ensure_ascii=False))


if __name__ == "__main__":
    main()
