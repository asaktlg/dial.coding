import matplotlib.pyplot as plt
import numpy as np

# ============================
# OvR Logistic Regression Results
# ============================

# Per-class metrics
classes = ["Neutral", "Positive", "Negative"]

precision = [0.58, 0.95, 0.72]
recall = [0.74, 0.67, 0.66]
f1_score = [0.65, 0.78, 0.69]

# Overall accuracy
accuracy = 0.69

# ============================
# Graph 1 – Metrics per Class
# ============================

x = np.arange(len(classes))
width = 0.25

plt.figure(figsize=(10, 5))

plt.bar(x - width, precision, width, label="precision")
plt.bar(x, recall, width, label="recall")
plt.bar(x + width, f1_score, width, label="f1-score")

plt.xticks(x, classes)
plt.ylim(0, 1)
plt.ylabel("Score")
plt.title("OvR Logistic Regression – Classification Metrics per Class")
plt.legend()
plt.grid(axis='y', linestyle='--', alpha=0.5)

plt.tight_layout()
plt.show()

# ============================
# Graph 2 – Accuracy Bar Chart
# ============================

plt.figure(figsize=(5, 5))

plt.bar(["OvR Logistic Regression"], [accuracy])
plt.ylim(0, 1)
plt.ylabel("Accuracy")
plt.title("Model Accuracy")

# Display accuracy value on top of bar
plt.text(0, accuracy + 0.02, f"{accuracy:.2f}", ha='center')

plt.grid(axis='y', linestyle='--', alpha=0.5)

plt.tight_layout()
plt.show()
