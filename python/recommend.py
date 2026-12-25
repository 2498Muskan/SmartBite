#!/usr/bin/env python3
"""SmartBite TF-IDF + cosine similarity recommender.
Input: base64-encoded JSON argument with query, diet, cuisine, recipes.
Output: JSON list sorted by similarity score.
"""
import sys
sys.stdout.reconfigure(encoding="utf-8")
import base64, json, sys
import pandas as pd
from sklearn.feature_extraction.text import TfidfVectorizer
from sklearn.metrics.pairwise import cosine_similarity

def main():
    payload = json.loads(base64.b64decode(sys.argv[1]).decode("utf-8"))
    recipes = payload.get("recipes", [])
    if not recipes:
        print("[]"); return
    frame = pd.DataFrame(recipes)
    def text(v):
        if isinstance(v, list): return " ".join(str(x) for x in v)
        return "" if v is None else str(v)
    for col in ("name", "cuisine", "meal_type", "diet", "ingredients", "instructions", "spice_level"):
        if col not in frame: frame[col] = ""
        frame[col] = frame[col].map(text)
    frame["document"] = (frame["name"] + " " + frame["cuisine"] + " " + frame["meal_type"] + " " +
                         frame["diet"] + " " + frame["ingredients"] + " " + frame["instructions"] + " " + frame["spice_level"])
    query = " ".join([text(payload.get("query")), text(payload.get("diet")), text(payload.get("cuisine"))]).strip()
    corpus = frame["document"].tolist() + [query or "Indian food recipe"]
    matrix = TfidfVectorizer(stop_words="english", ngram_range=(1, 2)).fit_transform(corpus)
    scores = cosine_similarity(matrix[-1], matrix[:-1]).ravel()
    results = []
    diet = text(payload.get("diet")).lower()
    cuisine = text(payload.get("cuisine")).lower()
    for idx, score in enumerate(scores):
        row = recipes[idx].copy()
        # Apply explicit dietary preference as a strong filter, without misclassifying "Any".
        rdiet = text(row.get("diet")).lower()
        if diet and "any" not in diet and rdiet != diet and not (diet == "vegetarian" and rdiet == "vegan"):
            continue
        rcuisine = text(row.get("cuisine")).lower()
        if cuisine and "any" not in cuisine and cuisine not in rcuisine:
            score *= 0.65
        row["score"] = round(float(score), 6)
        results.append(row)
    results.sort(key=lambda x: x.get("score", 0), reverse=True)
    print(json.dumps(results[:12], ensure_ascii=False))

if __name__ == "__main__":
    try:
        main()
    except Exception:
        print("[]")
