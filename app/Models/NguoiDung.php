<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class NguoiDung extends Authenticatable
{
    use Notifiable;

    protected $table = 'NguoiDung';
    protected $primaryKey = 'MaND';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'MaND','HoTen','Email','MatKhau','SoDienThoai','DiaChi','VaiTro','TrangThai','AnhDaiDien',
    ];

    protected $hidden = ['MatKhau'];

    // Laravel mặc định cột password là 'password', nên map:
    public function getAuthPassword()
    {
        return $this->MatKhau;
    }
}
