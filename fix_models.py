import os

base_path = r"c:\xampp\htdocs\hospital-management\app\Models"

models = {
    "Hospital": ["name", "contact_number", "address", "status"],
    "Patient": ["hospital_id", "name", "mobile", "abha_id", "age", "gender", "address"],
    "Doctor": ["hospital_id", "name", "specialization", "availability", "user_id"],
    "Appointment": ["hospital_id", "patient_id", "doctor_id", "appointment_date", "time_slot", "status", "consultation_notes", "prescription"],
    "Billing": ["hospital_id", "patient_id", "total_amount", "discount", "gst", "net_amount", "payment_mode", "status"],
    "Pharmacy": ["hospital_id", "medicine_name", "inventory_count", "expiry_date", "price"],
    "LabTest": ["hospital_id", "patient_id", "test_name", "status", "report_pdf_path"]
}

for name, fields in models.items():
    fillable = "        " + ",\n        ".join(f"'{f}'" for f in fields)
    content = f"""<?php

namespace App\\Models;

use Illuminate\\Database\\Eloquent\\Model;
use Illuminate\\Database\\Eloquent\\SoftDeletes;

class {name} extends Model
{{
    use SoftDeletes;

    protected $fillable = [
{fillable}
    ];

    public function hospital()
    {{
        return $this->belongsTo(Hospital::class);
    }}
"""
    # Add extra relationships
    if name == "Patient":
        content += """
    public function appointments()
    {
        return $this->hasMany(Appointment::class);
    }
"""
    elif name == "Doctor":
        content += """
    public function appointments()
    {
        return $this->hasMany(Appointment::class);
    }
"""
    elif name == "Appointment":
        content += """
    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }

    public function doctor()
    {
        return $this->belongsTo(Doctor::class);
    }
"""
    elif name == "Billing":
        content += """
    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }
"""
    elif name == "LabTest":
        content += """
    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }
"""

    content += "}\n"
    
    with open(os.path.join(base_path, f"{name}.php"), "w") as f:
        f.write(content)

print("Models updated successfully.")
