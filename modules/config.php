<?php
$A=[1,2];$R=[1,2,7];$F=[1,2,6];
$yn=[1=>'Yes',0=>'No'];$st=['Active'=>'Active','Inactive'=>'Inactive','Transferred'=>'Transferred','Graduated'=>'Graduated'];
$cls='SELECT id,name FROM classrooms';$stf='SELECT id,full_name FROM staff';$stu="SELECT id,CONCAT(full_name,' (',COALESCE(student_code,''),')') FROM students";$usr='SELECT id,username FROM users';
if(!function_exists('f')){
function f($l,$t='text',$o=null,$r=true){return [$l,$t,$o,$r];}
function m($g,$title,$table,$roles,$fields,$fixed=false){return compact('title','table','roles','fields','fixed')+['group'=>$g];}
}
return [
'years'=>m('Academics','Academic years','academic_years',$A,['name'=>f('Name'),'start_date'=>f('Starts','date'),'end_date'=>f('Ends','date'),'is_active'=>f('Active','select',$yn)]),
'classrooms'=>m('Academics','Classrooms','classrooms',$A,['name'=>f('Name'),'grade_level'=>f('Grade','number'),'section'=>f('Section'),'capacity'=>f('Capacity','number'),'class_teacher_id'=>f('Class teacher','ref',$stf,false)]),
'subjects'=>m('Academics','Subjects','subjects',$A,['code'=>f('Code'),'name'=>f('Name'),'grade_level'=>f('Grade','number'),'description'=>f('Description','text',null,false)]),
'assignments'=>m('Academics','Teacher assignments','teacher_assignments',$A,['staff_id'=>f('Teacher','ref',$stf),'classroom_id'=>f('Classroom','ref',$cls),'subject_id'=>f('Subject','ref','SELECT id,name FROM subjects'),'periods_per_week'=>f('Periods per week','number')]),
'exams'=>m('Academics','Examinations','examinations',$A,['name'=>f('Name'),'classroom_id'=>f('Classroom','ref',$cls),'subject_id'=>f('Subject','ref','SELECT id,name FROM subjects'),'exam_date'=>f('Date','date')]),
'students'=>m('People','Students','students',$R,['full_name'=>f('Full name'),'gender'=>f('Gender','select',['Female'=>'Female','Male'=>'Male']),'birth_date'=>f('Birth date','date'),'address'=>f('Address','text',null,false),'academic_year_id'=>f('Academic year','ref','SELECT id,name FROM academic_years'),'classroom_id'=>f('Classroom','ref',$cls),'status'=>f('Status','select',$st)]),
'parents'=>m('People','Parents','parents',$R,['full_name'=>f('Full name'),'phone'=>f('Phone'),'email'=>f('Email','email',null,false),'address'=>f('Address','text',null,false),'user_id'=>f('Login account','ref',$usr,false)]),
'guardians'=>m('People','Student guardians','student_parents',$R,['student_id'=>f('Student','ref',$stu),'parent_id'=>f('Parent','ref','SELECT id,full_name FROM parents'),'relationship'=>f('Relationship')]),
'staff'=>m('People','Faculty and staff','staff',$A,['full_name'=>f('Full name'),'phone'=>f('Phone'),'email'=>f('Email','email',null,false),'department'=>f('Department'),'designation'=>f('Designation'),'qualification'=>f('Qualification','text',null,false),'status'=>f('Status','select',$st),'user_id'=>f('Login account','ref',$usr,false)]),
'categories'=>m('Finance','Fee categories','fee_categories',$F,['name'=>f('Name'),'amount'=>f('Amount (ETB)','number')]),
'fees'=>m('Finance','Student fees','student_fees',$F,['student_id'=>f('Student','ref',$stu),'fee_category_id'=>f('Category','ref','SELECT id,name FROM fee_categories'),'amount'=>f('Amount (ETB)','number'),'discount'=>f('Discount (ETB)','number'),'due_date'=>f('Due date','date')]),
'payments'=>m('Finance','Payments','payments',$F,['student_fee_id'=>f('Fee','ref',"SELECT sf.id,CONCAT(s.full_name,' / ',c.name,' #',sf.id) FROM student_fees sf JOIN students s ON s.id=sf.student_id JOIN fee_categories c ON c.id=sf.fee_category_id"),'amount'=>f('Amount (ETB)','number'),'method'=>f('Method','select',['Cash'=>'Cash','Bank transfer'=>'Bank transfer','Telebirr'=>'Telebirr']),'paid_on'=>f('Paid on','date')]),
'notices'=>m('School','Announcements','notifications',$A,['title'=>f('Title'),'message'=>f('Message'),'posted_on'=>f('Date','date')]),
'users'=>m('School','User accounts','users',[1],['full_name'=>f('Full name'),'username'=>f('Username'),'password'=>f('Password (8+, blank keeps current)','password',null,false),'role_id'=>f('Role','ref','SELECT id,name FROM roles'),'is_active'=>f('Active','select',$yn)]),
'settings'=>m('School','School settings','school_settings',$A,['name'=>f('School name'),'code'=>f('School code'),'address'=>f('Address'),'phone'=>f('Phone','text',null,false),'email'=>f('Email','email',null,false),'website'=>f('Website','text',null,false),'currency'=>f('Currency')],true),
];
