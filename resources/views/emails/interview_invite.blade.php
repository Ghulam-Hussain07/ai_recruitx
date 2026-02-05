@component('mail::message')
# Interview Invitation

Hello **{{ $applicant->name }}**,  

You have been shortlisted for the position of:

### **{{ $job->title }}**

---

@if(!empty($slots))
### **Available Interview Slots**

@foreach($slots as $s)
- {{ $s }}
@endforeach

Please reply to this email or confirm your slot using the link provided by the company.
@endif

---

Thanks,<br>
{{ config('app.name') }}
@endcomponent
