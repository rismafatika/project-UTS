<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class StudentController extends Controller
{
    public function index()
    {
        return Student::all();
    }

    public function store(Request $request)
    {
       $validator = Validator::make($request->all(), [
    'nim' => 'sometimes|required|string|max:20|unique:students,nim,'.$id,
    'nama_lengkap' => 'sometimes|required|string|max:150',
    'email' => 'sometimes|required|email|max:100',
    'no_hp' => 'sometimes|required|string|max:20',
    'jurusan' => 'sometimes|required|string|max:100',
    'semester' => 'sometimes|required|in:1,2,3,4,5,6,7,8',
    'ipk' => 'sometimes|required|numeric|between:0,4.00',
    'status' => 'sometimes|required|in:aktif,cuti,lulus,dropout',
]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 400);
        }

        $student = Student::create($request->all());
        return response()->json($student, 201);
    }

    public function show($id)
    {
        $student = Student::find($id);
        if (is_null($student)) {
            return response()->json(['message' => 'Student not found'], 404);
        }
        return response()->json($student);
    }

  public function update(Request $request, $id)
{
    $student = Student::find($id);
    if (is_null($student)) {
        return response()->json(['message' => 'Student not found'], 404);
    }

    // 🔧 Ganti validasi jadi "sometimes|required"
    $validator = Validator::make($request->all(), [
        'nim' => 'sometimes|required|string|max:20|unique:students,nim,'.$id,
        'nama_lengkap' => 'sometimes|required|string|max:150',
        'email' => 'sometimes|required|email|max:100',
        'no_hp' => 'sometimes|required|string|max:20',
        'jurusan' => 'sometimes|required|string|max:100',
        'semester' => 'sometimes|required|in:1,2,3,4,5,6,7,8',
        'ipk' => 'sometimes|required|numeric|between:0,4.00',
        'status' => 'sometimes|required|in:aktif,cuti,lulus,dropout',
    ]);

    if ($validator->fails()) {
        return response()->json($validator->errors(), 400);
    }

    // ✅ update hanya field yang dikirim
    $student->update($request->all());
    return response()->json($student);
}


    public function destroy($id)
    {
        $student = Student::find($id);
        if (is_null($student)) {
            return response()->json(['message' => 'Student not found'], 404);
        }
        
        $student->delete();
        return response()->json(['message' => 'Student deleted successfully'], 200);
    }
}

