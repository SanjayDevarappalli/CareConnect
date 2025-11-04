<?php
// Test script for the AI summarization agent
// This simulates the API call without needing a web server

// Sample test texts
$testTexts = [
    'short' => "Artificial intelligence is transforming healthcare. Machine learning algorithms can now detect diseases earlier than traditional methods. This technology is saving lives every day.",
    
    'medical' => "The patient presented with acute respiratory distress syndrome following a severe case of pneumonia. Initial treatment included oxygen therapy and broad-spectrum antibiotics. The medical team monitored vital signs closely, including heart rate, blood pressure, and oxygen saturation levels. After three days of intensive care, the patient showed significant improvement. The doctor recommended continued monitoring and a gradual reduction in medication dosage. Follow-up appointments were scheduled for the next two weeks to ensure complete recovery.",
    
    'technical' => "Cloud computing has revolutionized the way businesses operate in the digital age. Companies can now scale their infrastructure dynamically based on demand, reducing costs and improving efficiency. The three main service models are Infrastructure as a Service (IaaS), Platform as a Service (PaaS), and Software as a Service (SaaS). Each model offers different levels of control and management. Security remains a top concern, with encryption and access controls being essential components. Modern cloud platforms provide robust monitoring and analytics tools to help organizations optimize their resources and maintain high availability.",
    
    'business' => "The company reported strong quarterly earnings, exceeding analyst expectations. Revenue grew by 25% year-over-year, driven by increased customer acquisition and product innovation. The management team announced plans to expand into new markets and invest heavily in research and development. Shareholders responded positively, with stock prices rising 15% following the announcement. The CEO emphasized the importance of maintaining customer satisfaction while pursuing aggressive growth strategies."
];

echo "=== AI Text Summarization Agent Test ===\n\n";

// Include the summarization logic
$apiCode = file_get_contents(__DIR__ . '/api/summarize.php');

// Extract functions from the API file
eval(preg_replace('/<\?php|header\(.*?\);|\$input.*?exit;|echo json_encode.*?;/s', '', $apiCode));

foreach ($testTexts as $type => $text) {
    echo "--- Testing: " . strtoupper($type) . " TEXT ---\n";
    echo "Original length: " . strlen($text) . " characters\n\n";
    
    try {
        $cleanedText = cleanText($text);
        $sentences = getSentences($cleanedText);
        $wordFrequency = getWordFrequency($cleanedText);
        $sentenceScores = scoreSentences($sentences, $wordFrequency);
        $summary = generateSummary($sentences, $sentenceScores, 'medium');
        $context = analyzeContext($cleanedText, $wordFrequency, $sentences);
        
        echo "Summary:\n" . $summary . "\n\n";
        echo "Domain: " . $context['domain'] . "\n";
        echo "Complexity: " . $context['complexity'] . "\n";
        echo "Top 5 keywords: " . implode(', ', array_slice(array_keys($wordFrequency), 0, 5)) . "\n";
        echo "Total sentences: " . count($sentences) . "\n";
        echo "Unique words: " . count($wordFrequency) . "\n";
        echo "\n" . str_repeat("=", 70) . "\n\n";
        
    } catch (Exception $e) {
        echo "ERROR: " . $e->getMessage() . "\n\n";
    }
}

echo "Test completed successfully!\n";
?>
