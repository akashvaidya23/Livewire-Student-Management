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

    public $email;

    public function mount() {
        $this->fill($this->student->only([
            'class_id',
            'email'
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
        $this->validate([
            'email' => ['required', 'email', \Illuminate\Validation\Rule::unique('students', 'email')->ignore($this->student->id)],
            'class_id' => ['required', 'numeric']
        ]);
        $this->form->updateStudent($this->class_id, $this->email);
        return $this->redirect(route('students.index'), navigate: true);
    }
}
