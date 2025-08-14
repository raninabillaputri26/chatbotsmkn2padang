<?php namespace App\Libraries;

use Sastrawi\Stemmer\StemmerFactory;
use App\Models\SynonymModel;

class NLP
{
    protected $stemmer;
    protected $synModel;

    public function __construct()
    {
        $factory = new StemmerFactory();
        $this->stemmer = $factory->createStemmer();
        $this->synModel = new SynonymModel();
    }

    public function preprocess($text)
    {
        $t = mb_strtolower($text, 'UTF-8');
        // remove punctuation
        $t = preg_replace('/[^\p{L}\p{N}\s]+/u', ' ', $t);
        // normalize spaces
        $t = preg_replace('/\s+/', ' ', $t);
        $t = trim($t);

        // tokenization
        $tokens = explode(' ', $t);
        // remove very short tokens
        $tokens = array_filter($tokens, function($w){ return strlen($w) > 1; });

        // synonyms normalization
        $syns = $this->synModel->findAll();
        if (!empty($syns)) {
            foreach ($syns as $s) {
                $from = mb_strtolower($s['synonym']);
                foreach ($tokens as &$tok) {
                    if ($tok === $from) $tok = $s['synonym']; // keep same; in real normalize to base keyword
                }
            }
        }

        // stemming using Sastrawi
        $stemmed = [];
        foreach ($tokens as $tok) {
            $stemmed[] = $this->stemmer->stem($tok);
        }

        return array_values($stemmed);
    }

    // patterns: array of patterns rows from DB (id_pattern, id_intents, pattern)
    public function matchPatterns(array $tokens, array $patterns)
    {
        // build vocabulary
        $docs = [];
        foreach ($patterns as $p) {
            $docs[] = $this->preprocess($p['pattern']);
        }

        $vocab = [];
        foreach ($docs as $d) {
            foreach ($d as $w) if (!in_array($w, $vocab)) $vocab[] = $w;
        }
        foreach ($tokens as $w) if (!in_array($w, $vocab)) $vocab[] = $w;

        // build tf for each doc
        $docTfs = [];
        foreach ($docs as $d) {
            $tf = array_fill_keys($vocab, 0);
            foreach ($d as $w) $tf[$w] += 1;
            // normalize
            $len = array_sum($tf) ?: 1;
            foreach ($tf as $k=>$v) $tf[$k] = $v / $len;
            $docTfs[] = $tf;
        }

        // input tf
        $inputTf = array_fill_keys($vocab, 0);
        foreach ($tokens as $w) if (isset($inputTf[$w])) $inputTf[$w] += 1;
        $len = array_sum($inputTf) ?: 1;
        foreach ($inputTf as $k=>$v) $inputTf[$k] = $v / $len;

        // idf
        $idf = array_fill_keys($vocab, 0);
        $N = count($docs);
        foreach ($vocab as $term) {
            $df = 0;
            foreach ($docs as $d) if (in_array($term, $d)) $df++;
            $idf[$term] = log(($N + 1) / ($df + 1)) + 1; // smooth idf
        }

        // tf-idf vectors
        $docVectors = [];
        foreach ($docTfs as $tf) {
            $vec = [];
            foreach ($vocab as $t) $vec[] = $tf[$t] * $idf[$t];
            $docVectors[] = $vec;
        }
        $inputVec = [];
        foreach ($vocab as $t) $inputVec[] = $inputTf[$t] * $idf[$t];

        // cosine similarity
        $bestScore = 0;
        $bestIndex = null;
        foreach ($docVectors as $i=>$vec) {
            $score = $this->cosineSimilarity($vec, $inputVec);
            if ($score > $bestScore) {
                $bestScore = $score;
                $bestIndex = $i;
            }
        }

        // get best intent if found
        $bestIntent = null;
        if ($bestIndex !== null) $bestIntent = $patterns[$bestIndex]['id_intents'];

        return ['best_score'=>$bestScore,'best_intent'=>$bestIntent,'best_pattern_index'=>$bestIndex];
    }

    private function cosineSimilarity($a, $b)
    {
        $dot = 0; $na = 0; $nb = 0;
        for ($i=0;$i<count($a);$i++){
            $dot += $a[$i] * $b[$i];
            $na += $a[$i] * $a[$i];
            $nb += $b[$i] * $b[$i];
        }
        if ($na == 0 || $nb == 0) return 0.0;
        return $dot / (sqrt($na) * sqrt($nb));
    }
}
