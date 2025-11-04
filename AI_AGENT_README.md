# AI Text Summarization & Context Analysis Agent

## Overview
This AI Agent provides intelligent text summarization and context analysis capabilities for the CareConnect application. It uses advanced natural language processing techniques to extract key information, generate summaries, and provide contextual insights from any text input.

## Features

### 1. **Text Summarization**
- Extractive summarization using sentence scoring algorithms
- Three summary length options: Short (2-3 sentences), Medium (4-5 sentences), Long (6-8 sentences)
- Intelligent sentence selection based on word frequency and position

### 2. **Context Analysis**
- Automatic domain detection (Medical/Healthcare, Technical/Technology, Business/Corporate, General)
- Tone and complexity assessment
- Key topic and phrase extraction
- Main focus identification

### 3. **Statistical Analysis**
- Word count, sentence count, character count
- Average sentence length calculation
- Unique word identification
- Estimated reading time

### 4. **User Interface**
- Clean, modern, responsive design
- Real-time processing with loading indicators
- Error handling and validation
- Keyboard shortcuts (Ctrl+Enter to analyze)

## File Structure

```
/vercel/sandbox/
├── ai-agent.php              # Main AI Agent page
├── api/
│   └── summarize.php         # Backend API for text processing
├── js/
│   └── ai-agent.js           # Frontend JavaScript logic
├── css/
│   └── ai-agent.css          # Styling for AI Agent interface
└── test-summarizer.php       # Test script for validation
```

## How It Works

### Backend Algorithm (api/summarize.php)

1. **Text Cleaning**: Removes extra whitespace and normalizes text
2. **Sentence Extraction**: Splits text into individual sentences
3. **Word Frequency Analysis**: Calculates frequency of meaningful words (excluding stop words)
4. **Sentence Scoring**: Scores sentences based on:
   - Word frequency (higher frequency = more important)
   - Sentence position (earlier sentences weighted higher)
   - Sentence length normalization
5. **Summary Generation**: Selects top-scored sentences while maintaining original order
6. **Context Analysis**: Identifies domain, tone, and complexity
7. **Key Phrase Extraction**: Finds important bigrams and topics

### Frontend (ai-agent.js)

- Handles user input and validation
- Makes asynchronous API calls to backend
- Displays results with animations
- Provides error handling and user feedback

## Usage

### Basic Usage

1. Navigate to `ai-agent.php` in your browser
2. Paste or type text into the input area (minimum 50 characters)
3. Select desired summary length
4. Click "Analyze & Summarize" or press Ctrl+Enter
5. View results including summary, context, and statistics

### API Usage

You can also call the API directly:

```javascript
fetch('api/summarize.php', {
    method: 'POST',
    headers: {
        'Content-Type': 'application/json'
    },
    body: JSON.stringify({
        text: 'Your text here...',
        length: 'medium' // 'short', 'medium', or 'long'
    })
})
.then(response => response.json())
.then(data => {
    if (data.success) {
        console.log('Summary:', data.summary);
        console.log('Context:', data.context);
        console.log('Statistics:', data.statistics);
    }
});
```

### API Response Format

```json
{
    "success": true,
    "summary": "Generated summary text...",
    "context": {
        "domain": "Medical/Healthcare",
        "tone": "Detailed and comprehensive",
        "complexity": "Medium",
        "key_topics": ["patient", "treatment", "medical"],
        "key_phrases": ["medical treatment", "patient care"],
        "main_focus": "The text primarily discusses patient, treatment, medical"
    },
    "statistics": {
        "total_words": 150,
        "total_sentences": 8,
        "total_characters": 890,
        "avg_sentence_length": 18.8,
        "unique_words": 95,
        "reading_time": 1
    },
    "keywords": {
        "patient": 5,
        "treatment": 4,
        "medical": 3
    }
}
```

## Testing

Run the test script to verify functionality:

```bash
php test-summarizer.php
```

This will test the summarization algorithm with various text types (medical, technical, business) and display results.

## Use Cases

### Healthcare Context
- Summarize patient medical reports
- Extract key information from clinical notes
- Analyze health-related articles and research

### General Use
- Summarize long articles or documents
- Extract key points from meeting notes
- Analyze email threads or messages
- Understand complex technical documentation

### Family Care Application
- Summarize daily activity logs
- Extract important health updates
- Analyze communication threads
- Process medical appointment notes

## Technical Details

### Algorithm Complexity
- Time Complexity: O(n*m) where n = number of sentences, m = average words per sentence
- Space Complexity: O(n + w) where w = unique words

### Stop Words
The algorithm filters out 80+ common English stop words to focus on meaningful content.

### Sentence Scoring Formula
```
score = (sum of word frequencies) / sentence_length
if sentence_index < 3:
    score *= 1.5  # Boost early sentences
```

## Customization

### Adjusting Summary Length
Edit the `$sentenceCount` array in `api/summarize.php`:

```php
$sentenceCount = [
    'short' => 3,   // Change these values
    'medium' => 5,
    'long' => 8
];
```

### Adding Stop Words
Add words to the `$stopWords` array in the `getWordFrequency()` function.

### Modifying Domain Detection
Add new domain terms in the `analyzeContext()` function:

```php
$customTerms = ['term1', 'term2', 'term3'];
```

## Browser Compatibility
- Chrome/Edge: ✅ Fully supported
- Firefox: ✅ Fully supported
- Safari: ✅ Fully supported
- Mobile browsers: ✅ Responsive design

## Performance
- Average processing time: < 1 second for texts up to 5000 words
- No external API dependencies
- Pure PHP implementation (no external libraries required)

## Security
- Input sanitization and validation
- XSS protection with HTML escaping
- CORS headers configured
- No data storage (stateless processing)

## Future Enhancements
- Multi-language support
- Sentiment analysis
- Named entity recognition
- Export summaries to PDF/Word
- Save and manage summaries
- Integration with user profiles

## Troubleshooting

### "No text provided for analysis"
- Ensure text input is not empty
- Minimum 50 characters required

### "Text is too short or contains no valid sentences"
- Input must contain at least one complete sentence
- Check for proper punctuation

### API Connection Error
- Verify `api/summarize.php` file exists
- Check file permissions
- Ensure PHP is properly configured

## Credits
Developed for CareConnect - Family Care Application
Algorithm: Extractive summarization with TF-based sentence scoring
