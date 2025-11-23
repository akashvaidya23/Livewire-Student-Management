<?php

namespace App\Livewire\Forms;

use App\Models\Section;
use App\Models\Student;
use Livewire\Attributes\Validate;
use Livewire\Form;

class UpdateStudentForm extends Form
{
    public ?Student $student;

    #[Validate('required')]
    public $name;

    #[Validate('required|email|unique:users')]
    public $email; 

    #[Validate('required')]
    public $section_id;

    public $sections = [];

    public function setStudent(Student $student) {
        $this->student = $student;

        $this->fill($student->only([
            'name',
            'email',
            'class_id',
            'section_id'
        ]));

        $this->sections = Section::where('class_id', $student->class_id)
            ->get();

    }

    public function updateStudent($class_id) {
        $this->validate([
            'email' => ['required', 'email', \Illuminate\Validation\Rule::unique('students', 'email')->ignore($this->student->id)]
        ]);

        $this->student->update([
            'name' => $this->name,
            'email' => $this->email,
            'class_id' => $class_id,
            'section_id' => $this->section_id
        ]);
    }

    public function setSections($value) {
        $this->sections = Section::where('class_id', $value)->get();
    }
}
