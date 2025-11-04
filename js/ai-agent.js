document.addEventListener("DOMContentLoaded", function() {
    const inputText = document.getElementById("input-text");
    const analyzeBtn = document.getElementById("analyze-btn");
    const clearBtn = document.getElementById("clear-btn");
    const summaryLength = document.getElementById("summary-length");
    const resultsSection = document.getElementById("results-section");
    const errorMessage = document.getElementById("error-message");
    const summaryOutput = document.getElementById("summary-output");
    const contextOutput = document.getElementById("context-output");
    const statsOutput = document.getElementById("stats-output");
    const btnText = analyzeBtn.querySelector(".btn-text");
    const loader = analyzeBtn.querySelector(".loader");

    // Analyze button click handler
    analyzeBtn.addEventListener("click", async function() {
        const text = inputText.value.trim();
        
        if (text === "") {
            showError("Please enter some text to analyze.");
            return;
        }

        if (text.length < 50) {
            showError("Please enter at least 50 characters for meaningful analysis.");
            return;
        }

        hideError();
        setLoading(true);
        resultsSection.style.display = "none";

        try {
            const response = await fetch("api/summarize.php", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json"
                },
                body: JSON.stringify({
                    text: text,
                    length: summaryLength.value
                })
            });

            const data = await response.json();

            if (data.success) {
                displayResults(data);
            } else {
                showError(data.error || "An error occurred during analysis.");
            }
        } catch (error) {
            showError("Failed to connect to the analysis service. Please try again.");
            console.error("Error:", error);
        } finally {
            setLoading(false);
        }
    });

    // Clear button handler
    clearBtn.addEventListener("click", function() {
        inputText.value = "";
        resultsSection.style.display = "none";
        hideError();
        inputText.focus();
    });

    // Enter key handler (Ctrl+Enter to analyze)
    inputText.addEventListener("keydown", function(e) {
        if (e.ctrlKey && e.key === "Enter") {
            analyzeBtn.click();
        }
    });

    // Display results function
    function displayResults(data) {
        // Display summary
        summaryOutput.innerHTML = `<p>${escapeHtml(data.summary)}</p>`;

        // Display context and key points
        let contextHtml = `
            <div class="context-item">
                <strong>Domain:</strong> ${escapeHtml(data.context.domain)}
            </div>
            <div class="context-item">
                <strong>Tone:</strong> ${escapeHtml(data.context.tone)}
            </div>
            <div class="context-item">
                <strong>Complexity:</strong> ${escapeHtml(data.context.complexity)}
            </div>
            <div class="context-item">
                <strong>Main Focus:</strong> ${escapeHtml(data.context.main_focus)}
            </div>
        `;

        if (data.context.key_topics && data.context.key_topics.length > 0) {
            contextHtml += `
                <div class="context-item">
                    <strong>Key Topics:</strong>
                    <div class="tags">
                        ${data.context.key_topics.map(topic => 
                            `<span class="tag">${escapeHtml(topic)}</span>`
                        ).join('')}
                    </div>
                </div>
            `;
        }

        if (data.context.key_phrases && data.context.key_phrases.length > 0) {
            contextHtml += `
                <div class="context-item">
                    <strong>Key Phrases:</strong>
                    <div class="tags">
                        ${data.context.key_phrases.map(phrase => 
                            `<span class="tag tag-phrase">${escapeHtml(phrase)}</span>`
                        ).join('')}
                    </div>
                </div>
            `;
        }

        contextOutput.innerHTML = contextHtml;

        // Display statistics
        const stats = data.statistics;
        statsOutput.innerHTML = `
            <div class="stat-item">
                <div class="stat-value">${stats.total_words.toLocaleString()}</div>
                <div class="stat-label">Words</div>
            </div>
            <div class="stat-item">
                <div class="stat-value">${stats.total_sentences}</div>
                <div class="stat-label">Sentences</div>
            </div>
            <div class="stat-item">
                <div class="stat-value">${stats.total_characters.toLocaleString()}</div>
                <div class="stat-label">Characters</div>
            </div>
            <div class="stat-item">
                <div class="stat-value">${stats.avg_sentence_length}</div>
                <div class="stat-label">Avg Words/Sentence</div>
            </div>
            <div class="stat-item">
                <div class="stat-value">${stats.unique_words}</div>
                <div class="stat-label">Unique Words</div>
            </div>
            <div class="stat-item">
                <div class="stat-value">${stats.reading_time} min</div>
                <div class="stat-label">Reading Time</div>
            </div>
        `;

        // Show results section with animation
        resultsSection.style.display = "block";
        setTimeout(() => {
            resultsSection.classList.add("fade-in");
        }, 10);
    }

    // Helper functions
    function setLoading(isLoading) {
        if (isLoading) {
            analyzeBtn.disabled = true;
            btnText.style.display = "none";
            loader.style.display = "inline-block";
        } else {
            analyzeBtn.disabled = false;
            btnText.style.display = "inline";
            loader.style.display = "none";
        }
    }

    function showError(message) {
        errorMessage.textContent = message;
        errorMessage.style.display = "block";
        setTimeout(() => {
            errorMessage.classList.add("shake");
        }, 10);
        setTimeout(() => {
            errorMessage.classList.remove("shake");
        }, 500);
    }

    function hideError() {
        errorMessage.style.display = "none";
        errorMessage.textContent = "";
    }

    function escapeHtml(text) {
        const div = document.createElement("div");
        div.textContent = text;
        return div.innerHTML;
    }

    // Add tooltip for keyboard shortcut
    inputText.setAttribute("title", "Press Ctrl+Enter to analyze");
});
