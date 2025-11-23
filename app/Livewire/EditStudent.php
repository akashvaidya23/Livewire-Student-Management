<?php

namespace App\Livewire;

use App\Livewire\Forms\UpdateStudentForm;
use App\Models\classes;
use App\Models\Student;
use Livewire\Component;

class EditStudent extends Component
{
    public UpdateStudentForm $form;
    public Student $student;
    public $class_id;

    // protected $rules = [
    //     'name' => 'required|min:5',
    //     'class_id' => 'required',
    //     'section_id' => 'required'
    // ];

    public function mount() {
        $this->fill($this->student->only([
            'class_id',
        ]));
        $this->form->setStudent($this->student);
    }

    public function render()
    {
        return view('livewire.edit-student', [
            'classes' => classes::all(),
        ]);
    }

    public function updatedClassId($value) {
        $this->form->setSections($value);
    }

    public function updateStudent() {
        $this->form->updateStudent($this->class_id);
        return $this->redirect(route('students.index'), navigate: true);
    }
}
