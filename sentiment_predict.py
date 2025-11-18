import sys
import joblib

# Load model + vectorizer
model = joblib.load("sentiment_model.pkl")
vectorizer = joblib.load("vectorizer.pkl")

# Get feedback from PHP
feedback = sys.argv[1]

# Transform and predict
X = vectorizer.transform([feedback])
prediction = model.predict(X)[0]

# Print only the sentiment (so PHP can capture it)
print(prediction)
