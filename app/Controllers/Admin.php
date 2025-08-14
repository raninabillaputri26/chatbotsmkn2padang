<?php namespace App\Controllers;

use CodeIgniter\Controller;
use Config\Database;

class Admin extends Controller
{
    protected $db;

    public function __construct()
    {
        $this->db = Database::connect();
    }

    // =======================
    // DASHBOARD
    // =======================
    public function index()
    {
        $session = session();

        // Statistik
        $totalIntents   = $this->db->table('intents')->countAllResults();
        $totalPatterns  = $this->db->table('patterns')->countAllResults();
        $totalResponses = $this->db->table('responses')->countAllResults();
        $totalLogs      = $this->db->table('logs')->countAllResults();

        // Logs terbaru
        $logs = $this->db->table('logs')
            ->select('
                logs.created_at, 
                logs.user_input as question, 
                responses.text as answer, 
                logs.confidence_score, 
                intents.keyword as intent_keyword
            ')
            ->join('responses', 'responses.id_responses = logs.id_responses', 'left')
            ->join('intents', 'intents.id_intents = logs.id_intents', 'left')
            ->orderBy('logs.created_at', 'DESC')
            ->limit(5)
            ->get()
            ->getResultArray();

        return view('admin/dashboard', [
            'totalIntents'   => $totalIntents,
            'totalPatterns'  => $totalPatterns,
            'totalResponses' => $totalResponses,
            'totalLogs'      => $totalLogs,
            'logs'           => $logs,
            'username'       => $session->get('username')
        ]);
    }

    // =======================
    // INTENTS
    // =======================
    public function intents()
    {
        $data['intents'] = $this->db->table('intents')->get()->getResultArray();
        return view('admin/intents', $data);
    }

    public function saveIntent()
    {
        $id = $this->request->getPost('id_intents');
        $data = [
            'keyword'     => $this->request->getPost('keyword'),
            'description' => $this->request->getPost('description'),
            'category'    => $this->request->getPost('category')
        ];

        if ($id) {
            $this->db->table('intents')->where('id_intents', $id)->update($data);
        } else {
            $this->db->table('intents')->insert($data);
        }
        return redirect()->to('/admin/intents');
    }

    public function deleteIntent()
    {
        $id = $this->request->getPost('id_intents');
        $this->db->table('intents')->where('id_intents', $id)->delete();
        return redirect()->to('/admin/intents');
    }

    // =======================
    // PATTERNS
    // =======================
    public function patterns()
    {
        $data['patterns'] = $this->db->table('patterns')
            ->select('patterns.*, intents.keyword')
            ->join('intents', 'intents.id_intents = patterns.id_intents', 'left')
            ->get()->getResultArray();

        // Ambil intents untuk dropdown
        $data['intents'] = $this->db->table('intents')->get()->getResultArray();

        return view('admin/patterns', $data);
    }

    public function savePattern()
    {
        $id = $this->request->getPost('id_pattern');
        $data = [
            'id_intents' => $this->request->getPost('id_intents'),
            'pattern'    => $this->request->getPost('pattern')
        ];

        if ($id) {
            $this->db->table('patterns')->where('id_pattern', $id)->update($data);
        } else {
            $this->db->table('patterns')->insert($data);
        }
        return redirect()->to('/admin/patterns');
    }

    public function deletePattern()
    {
        $id = $this->request->getPost('id_pattern');
        $this->db->table('patterns')->where('id_pattern', $id)->delete();
        return redirect()->to('/admin/patterns');
    }

    // =======================
    // RESPONSES
    // =======================
    public function responses()
    {
        $data['responses'] = $this->db->table('responses')
            ->select('responses.*, intents.keyword')
            ->join('intents', 'intents.id_intents = responses.id_intents', 'left')
            ->get()->getResultArray();

        // Ambil intents untuk dropdown
        $data['intents'] = $this->db->table('intents')->get()->getResultArray();

        return view('admin/responses', $data);
    }

    public function saveResponse()
    {
        $id = $this->request->getPost('id_responses');
        $data = [
            'id_intents' => $this->request->getPost('id_intents'),
            'text'       => $this->request->getPost('text')
        ];

        if ($id) {
            $this->db->table('responses')->where('id_responses', $id)->update($data);
        } else {
            $this->db->table('responses')->insert($data);
        }
        return redirect()->to('/admin/responses');
    }

    public function deleteResponse()
    {
        $id = $this->request->getPost('id_responses');
        $this->db->table('responses')->where('id_responses', $id)->delete();
        return redirect()->to('/admin/responses');
    }

    // =======================
    // SYNONYMS
    // =======================
    public function synonyms()
    {
        $data['synonyms'] = $this->db->table('synonyms')
            ->select('synonyms.*, intents.keyword')
            ->join('intents', 'intents.id_intents = synonyms.id_intents', 'left')
            ->get()->getResultArray();

        // Ambil intents untuk dropdown
        $data['intents'] = $this->db->table('intents')->get()->getResultArray();

        return view('admin/synonyms', $data);
    }

    public function saveSynonym()
    {
        $id = $this->request->getPost('id_synonym');
        $data = [
            'id_intents' => $this->request->getPost('id_intents'),
            'synonym'    => $this->request->getPost('synonym')
        ];

        if ($id) {
            $this->db->table('synonyms')->where('id_synonym', $id)->update($data);
        } else {
            $this->db->table('synonyms')->insert($data);
        }
        return redirect()->to('/admin/synonyms');
    }

    public function deleteSynonym()
    {
        $id = $this->request->getPost('id_synonym');
        $this->db->table('synonyms')->where('id_synonym', $id)->delete();
        return redirect()->to('/admin/synonyms');
    }

    // =======================
    // LOGS
    // =======================
    public function logs()
    {
        $data['logs'] = $this->db->table('logs')
            ->select('
                logs.*, 
                responses.text as answer, 
                intents.keyword as intent_keyword
            ')
            ->join('responses', 'responses.id_responses = logs.id_responses', 'left')
            ->join('intents', 'intents.id_intents = logs.id_intents', 'left')
            ->orderBy('logs.created_at', 'DESC')
            ->get()->getResultArray();
        return view('admin/logs', $data);
    }

    public function deleteLog()
    {
        $id = $this->request->getPost('id_logs');
        $this->db->table('logs')->where('id_logs', $id)->delete();
        return redirect()->to('/admin/logs');
    }
}
