<?php

namespace App\Livewire\Forms;

use App\Models\Section;
use App\Models\Student;
use Livewire\Attributes\Validate;
use Livewire\Form;

class CreateStudentForm extends Form
{
    #[Validate('required')]
    public $name;

    #[Validate('required|email|unique:users')]
    public $email; 

    #[Validate('required')]
    public $section_id;


    public $sections = [];

    public function storeStudent($class_id) {
        $this->validate();

        Student::create([
            'name' => $this->name,
            'email' => $this->email,
            'class_id' => $class_id,
            'section_id' => $this->section_id
        ]);
    }

    public function setSections($class_id) {
        return $this->sections = Section::where('class_id', $class_id)->get();
    }
}
