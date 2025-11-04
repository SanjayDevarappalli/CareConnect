<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

// Get JSON input
$input = json_decode(file_get_contents('php://input'), true);

if (!isset($input['text']) || empty(trim($input['text']))) {
    echo json_encode([
        'success' => false,
        'error' => 'No text provided for analysis'
    ]);
    exit;
}

$text = trim($input['text']);
$summaryLength = isset($input['length']) ? $input['length'] : 'medium';

// Text Analysis and Summarization Functions

/**
 * Clean and normalize text
 */
function cleanText($text) {
    // Remove extra whitespace
    $text = preg_replace('/\s+/', ' ', $text);
    // Remove special characters but keep punctuation
    $text = preg_replace('/[^\w\s\.\,\!\?\;\:\-\(\)]]/u', '', $text);
    return trim($text);
}

/**
 * Split text into sentences
 */
function getSentences($text) {
    // Split by common sentence endings
    $sentences = preg_split('/(?<=[.!?])\s+/', $text, -1, PREG_SPLIT_NO_EMPTY);
    return array_filter($sentences, function($s) {
        return strlen(trim($s)) > 10; // Filter out very short sentences
    });
}

/**
 * Calculate word frequency (excluding common stop words)
 */
function getWordFrequency($text) {
    $stopWords = ['the', 'is', 'at', 'which', 'on', 'a', 'an', 'as', 'are', 'was', 'were', 
                  'be', 'been', 'being', 'have', 'has', 'had', 'do', 'does', 'did', 'will',
                  'would', 'could', 'should', 'may', 'might', 'must', 'can', 'of', 'to', 'in',
                  'for', 'with', 'by', 'from', 'up', 'about', 'into', 'through', 'during',
                  'before', 'after', 'above', 'below', 'between', 'under', 'again', 'further',
                  'then', 'once', 'here', 'there', 'when', 'where', 'why', 'how', 'all', 'both',
                  'each', 'few', 'more', 'most', 'other', 'some', 'such', 'no', 'nor', 'not',
                  'only', 'own', 'same', 'so', 'than', 'too', 'very', 'and', 'but', 'or', 'if',
                  'because', 'while', 'this', 'that', 'these', 'those', 'i', 'you', 'he', 'she',
                  'it', 'we', 'they', 'them', 'their', 'what', 'who'];
    
    $words = str_word_count(strtolower($text), 1);
    $frequency = [];
    
    foreach ($words as $word) {
        if (strlen($word) > 3 && !in_array($word, $stopWords)) {
            $frequency[$word] = isset($frequency[$word]) ? $frequency[$word] + 1 : 1;
        }
    }
    
    arsort($frequency);
    return $frequency;
}

/**
 * Score sentences based on word frequency and position
 */
function scoreSentences($sentences, $wordFrequency) {
    $scores = [];
    $totalSentences = count($sentences);
    
    foreach ($sentences as $index => $sentence) {
        $words = str_word_count(strtolower($sentence), 1);
        $score = 0;
        
        foreach ($words as $word) {
            if (isset($wordFrequency[$word])) {
                $score += $wordFrequency[$word];
            }
        }
        
        // Normalize by sentence length
        $wordCount = count($words);
        if ($wordCount > 0) {
            $score = $score / $wordCount;
        }
        
        // Boost score for sentences at the beginning (often contain main ideas)
        if ($index < 3) {
            $score *= 1.5;
        }
        
        $scores[$index] = $score;
    }
    
    return $scores;
}

/**
 * Extract key phrases and topics
 */
function extractKeyPhrases($text, $wordFrequency, $limit = 10) {
    $phrases = [];
    
    // Get top words
    $topWords = array_slice($wordFrequency, 0, $limit, true);
    
    // Find bigrams (two-word phrases)
    $words = str_word_count(strtolower($text), 1);
    for ($i = 0; $i < count($words) - 1; $i++) {
        $bigram = $words[$i] . ' ' . $words[$i + 1];
        if (isset($topWords[$words[$i]]) || isset($topWords[$words[$i + 1]])) {
            $phrases[$bigram] = isset($phrases[$bigram]) ? $phrases[$bigram] + 1 : 1;
        }
    }
    
    arsort($phrases);
    return array_slice($phrases, 0, 5, true);
}

/**
 * Generate summary based on length preference
 */
function generateSummary($sentences, $scores, $length) {
    $sentenceCount = [
        'short' => min(3, count($sentences)),
        'medium' => min(5, count($sentences)),
        'long' => min(8, count($sentences))
    ];
    
    $targetCount = $sentenceCount[$length];
    
    // Get top scored sentences
    arsort($scores);
    $topIndices = array_slice(array_keys($scores), 0, $targetCount, true);
    sort($topIndices); // Maintain original order
    
    $summarySentences = [];
    foreach ($topIndices as $index) {
        $summarySentences[] = $sentences[$index];
    }
    
    return implode(' ', $summarySentences);
}

/**
 * Analyze context and extract insights
 */
function analyzeContext($text, $wordFrequency, $sentences) {
    $context = [];
    
    // Determine text type/domain
    $medicalTerms = ['patient', 'doctor', 'medical', 'health', 'treatment', 'diagnosis', 'symptom', 'medication', 'hospital', 'clinic'];
    $technicalTerms = ['system', 'data', 'process', 'algorithm', 'software', 'technology', 'application', 'development'];
    $businessTerms = ['company', 'business', 'market', 'customer', 'revenue', 'strategy', 'management', 'product'];
    
    $medicalCount = 0;
    $technicalCount = 0;
    $businessCount = 0;
    
    foreach ($wordFrequency as $word => $freq) {
        if (in_array($word, $medicalTerms)) $medicalCount += $freq;
        if (in_array($word, $technicalTerms)) $technicalCount += $freq;
        if (in_array($word, $businessTerms)) $businessCount += $freq;
    }
    
    $domain = 'General';
    if ($medicalCount > $technicalCount && $medicalCount > $businessCount) {
        $domain = 'Medical/Healthcare';
    } elseif ($technicalCount > $medicalCount && $technicalCount > $businessCount) {
        $domain = 'Technical/Technology';
    } elseif ($businessCount > $medicalCount && $businessCount > $technicalCount) {
        $domain = 'Business/Corporate';
    }
    
    $context['domain'] = $domain;
    $context['tone'] = strlen($text) > 1000 ? 'Detailed and comprehensive' : 'Concise and focused';
    $context['complexity'] = count($wordFrequency) > 100 ? 'High' : (count($wordFrequency) > 50 ? 'Medium' : 'Low');
    
    return $context;
}

// Process the text
try {
    $cleanedText = cleanText($text);
    $sentences = getSentences($cleanedText);
    
    if (count($sentences) < 1) {
        throw new Exception('Text is too short or contains no valid sentences');
    }
    
    $wordFrequency = getWordFrequency($cleanedText);
    $sentenceScores = scoreSentences($sentences, $wordFrequency);
    $summary = generateSummary($sentences, $sentenceScores, $summaryLength);
    $keyPhrases = extractKeyPhrases($cleanedText, $wordFrequency);
    $context = analyzeContext($cleanedText, $wordFrequency, $sentences);
    
    // Get top keywords
    $topKeywords = array_slice($wordFrequency, 0, 10, true);
    
    // Calculate statistics
    $stats = [
        'total_words' => str_word_count($text),
        'total_sentences' => count($sentences),
        'total_characters' => strlen($text),
        'avg_sentence_length' => round(str_word_count($text) / count($sentences), 1),
        'unique_words' => count($wordFrequency),
        'reading_time' => ceil(str_word_count($text) / 200) // Average reading speed: 200 words/min
    ];
    
    // Build context explanation
    $contextExplanation = [
        'domain' => $context['domain'],
        'tone' => $context['tone'],
        'complexity' => $context['complexity'],
        'key_topics' => array_keys($topKeywords),
        'key_phrases' => array_keys($keyPhrases),
        'main_focus' => 'The text primarily discusses ' . implode(', ', array_slice(array_keys($topKeywords), 0, 3))
    ];
    
    echo json_encode([
        'success' => true,
        'summary' => $summary,
        'context' => $contextExplanation,
        'statistics' => $stats,
        'keywords' => $topKeywords
    ]);
    
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'error' => $e->getMessage()
    ]);
}
?>
