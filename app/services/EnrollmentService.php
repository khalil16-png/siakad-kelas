                    $old->ends_at > $o->starts_at) {
                    $this->fail('Jadwal bentrok dengan KRS lain.');
                }             }             return Enrollment::create([                 'student_id'=>$student->id,'offering_id'=>$o->id,
                'period'=>$o->period,'course_code'=>$o->course->code,
                'course_name'=>$o->course->name,'credits'=>$o->credits,
                'status'=>'pending',
            ]);
        }, 3);
    }
}
