<?php

namespace App\Livewire;

use App\Livewire\Forms\CreateStudentForm;
use App\Models\classes;
use Livewire\Attributes\Validate;
use Livewire\Component;

class CreateStudent extends Component
{
    public CreateStudentForm $form;

    #[Validate('required')]
    public $class_id;

    public function updatedClassId($value) {
        $this->form->setSections($value);
    }

    public function render()
    {
        return view('livewire.create-student', [
            'classes' => classes::all(),
        ]);
    }

    public function addStudent() {
        $this->validate();
        $this->form->storeStudent($this->class_id);
        return $this->redirect(route('students.index'), navigate:true);
    }
}
