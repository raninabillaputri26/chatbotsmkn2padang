<?php namespace App\Controllers;

use App\Models\PatternModel;
use App\Models\ResponseModel;
use App\Models\LogModel;
use App\Libraries\NLP;
use CodeIgniter\Controller;

class Chatbot extends Controller
{
    protected $nlp;
    protected $patternModel;
    protected $responseModel;
    protected $logModel;

    public function __construct()
    {
        $this->nlp = new NLP();
        $this->patternModel = new PatternModel();
        $this->responseModel = new ResponseModel();
        $this->logModel = new LogModel();
    }

    public function index()
    {
        return view('chatbot/index');
    }

    public function ask()
    {
        $q = trim($this->request->getPost('question'));
        if (empty($q)) {
            return $this->response->setJSON([
                'status' => 0,
                'message' => 'Pertanyaan kosong'
            ]);
        }

        // Preprocessing input
        $tokens = $this->nlp->preprocess($q);

        // Ambil semua patterns
        $patterns = $this->patternModel->findAll();
        if (empty($patterns)) {
            $this->saveLog($q, null, null, 0);
            $text = $this->getFallbackResponse();
            return $this->response->setJSON([
                'status' => 1,
                'answer' => $text,
                'confidence' => 0
            ]);
        }

        // Matching
        $result = $this->nlp->matchPatterns($tokens, $patterns);

        if ($result['best_score'] >= 0.45) {
            $resp = $this->responseModel
                ->where('id_intents', $result['best_intent'])
                ->first();
            $text = $resp ? $resp['text'] : 'Jawaban ditemukan di intent namun belum ada respon.';

            $this->saveLog($q, $result['best_intent'], $resp['id_responses'] ?? null, $result['best_score']);

            return $this->response->setJSON([
                'status' => 1,
                'answer' => $text,
                'confidence' => $result['best_score']
            ]);
        } else {
            $this->saveLog($q, null, null, $result['best_score']);
            $text = $this->getFallbackResponse();
            return $this->response->setJSON([
                'status' => 1,
                'answer' => $text,
                'confidence' => $result['best_score']
            ]);
        }
    }

    private function saveLog($input, $id_intents, $id_responses, $score)
    {
        $this->logModel->save([
            'user_input' => $input,
            'id_intents' => $id_intents,
            'id_responses' => $id_responses,
            'confidence_score' => $score
        ]);
    }

    private function getFallbackResponse()
    {
        $fallback = $this->responseModel->where('id_intents', 53)->first();
        return $fallback ? $fallback['text'] : 'Maaf, DUO AI belum memahami. Coba kata kunci lain.';
    }
}
