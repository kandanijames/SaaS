namespace App\Models;
use CodeIgniter\Model;

class ExamPaperModel extends Model {
    protected $table = 'exam_papers';
    protected $primaryKey = 'id';
    protected $allowedFields = ['blueprint_id', 'teacher_id', 'title', 'status', 'current_ao1', 'current_ao2', 'current_ao3'];
}