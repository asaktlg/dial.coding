import pandas as pd
from sklearn.model_selection import train_test_split
from sklearn.feature_extraction.text import TfidfVectorizer
from sklearn.linear_model import LogisticRegression
from sklearn.naive_bayes import MultinomialNB
from sklearn.ensemble import RandomForestClassifier, StackingClassifier
from sklearn.metrics import classification_report, confusion_matrix
import matplotlib.pyplot as plt
import seaborn as sns
import pickle

# ==============================
# Load and clean dataset
# ==============================
data = pd.read_csv("ValidatedDataset.csv", encoding="utf-8")

if "feedback" not in data.columns or "sentiment" not in data.columns:
    raise ValueError(" The CSV must contain 'feedback' and 'sentiment' columns.")

data = data[['feedback', 'sentiment']]
data = data.dropna(subset=['feedback', 'sentiment'])
data['feedback'] = data['feedback'].astype(str)

print(" Dataset loaded. Shape:", data.shape)

# ==============================
# Features and labels
# ==============================
X = data['feedback']
y = data['sentiment']

X_train, X_test, y_train, y_test = train_test_split(
    X, y, test_size=0.2, random_state=42
)

# ==============================
# TF-IDF Vectorization
# ==============================
vectorizer = TfidfVectorizer(max_features=2000)
X_train_tfidf = vectorizer.fit_transform(X_train)
X_test_tfidf = vectorizer.transform(X_test)

# ==============================
# 1️⃣ Logistic Regression Model
# ==============================
lr_model = LogisticRegression(max_iter=1000)
lr_model.fit(X_train_tfidf, y_train)

y_pred_lr = lr_model.predict(X_test_tfidf)
print("\n--- Logistic Regression Classification Report ---\n")
print(classification_report(y_test, y_pred_lr))

# Confusion matrix for LR
cm_lr = confusion_matrix(y_test, y_pred_lr)

# ==============================
# 2️⃣ Stacking Classifier
# ==============================
base_models = [
    ('lr', LogisticRegression(max_iter=1000)),
    ('rf', RandomForestClassifier(n_estimators=200, random_state=42)),
    ('nb', MultinomialNB())
]

stack_model = StackingClassifier(
    estimators=base_models,
    final_estimator=LogisticRegression(),
    passthrough=True
)

stack_model.fit(X_train_tfidf, y_train)

y_pred_stack = stack_model.predict(X_test_tfidf)
print("\n--- Stacking Classifier Classification Report ---\n")
print(classification_report(y_test, y_pred_stack))

# Confusion matrix for Stacking
cm_stack = confusion_matrix(y_test, y_pred_stack)

# ==============================
# Plot confusion matrices side by side
# ==============================
plt.figure(figsize=(12, 5))

# Logistic Regression CM
plt.subplot(1, 2, 1)
sns.heatmap(cm_lr, annot=True, fmt="d", cmap="Blues",
            xticklabels=lr_model.classes_,
            yticklabels=lr_model.classes_)
plt.title("Logistic Regression Confusion Matrix")
plt.xlabel("Predicted")
plt.ylabel("Actual")

# Stacking CM
plt.subplot(1, 2, 2)
sns.heatmap(cm_stack, annot=True, fmt="d", cmap="Greens",
            xticklabels=stack_model.classes_,
            yticklabels=stack_model.classes_)
plt.title("Stacking Model Confusion Matrix")
plt.xlabel("Predicted")
plt.ylabel("Actual")

plt.tight_layout()
plt.show()

# ==============================
# Save models + vectorizer
# ==============================
with open("sentiment_model_lr.pkl", "wb") as f:
    pickle.dump(lr_model, f)

with open("stacking_sentiment_model.pkl", "wb") as f:
    pickle.dump(stack_model, f)

with open("vectorizer.pkl", "wb") as f:
    pickle.dump(vectorizer, f)

print("\nModels training complete. Files saved:")
print(" - Logistic Regression: sentiment_model_lr.pkl")
print(" - Stacking Model: stacking_sentiment_model.pkl")
print(" - Vectorizer: vectorizer.pkl")
