<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens; // Thêm nếu bạn làm API

/**
 * Class User
 * @package App\Models
 * 
 * @property int $id
 * @property string $name
 * @property string $email
 * @property string $password
 * @property string|null $cap_bac
 * @property string|null $chuc_vu
 * @property string|null $ghi_chu
 * @property int $role_id
 */
class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * Các thuộc tính có thể gán hàng loạt (Mass Assignment).
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'cap_bac',
        'chuc_vu',
        'ghi_chu',
        'role_id',
        'is_active',
    ];

    /**
     * Các thuộc tính nên ẩn khi xuất dữ liệu (JSON/Array).
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Ép kiểu dữ liệu (Casting).
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'role_id' => 'integer',
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | Mối quan hệ (Relationships)
    |--------------------------------------------------------------------------
    */

    /**
     * Lấy thông tin vai trò của người dùng.
     */
    public function role(): BelongsTo
    {
        return $this->belongsTo(Role::class, 'role_id');
    }

    /*
    |--------------------------------------------------------------------------
    | Các phương thức hỗ trợ (Helper Methods)
    |--------------------------------------------------------------------------
    */

    /**
     * Kiểm tra người dùng có vai trò cụ thể nào đó không.
     * 
     * @param string $roleName
     * @return bool
     */
    public function hasRole(string $roleName): bool
    {
        return $this->role && $this->role->name === $roleName;
    }

    /**
     * Kiểm tra xem có phải quản trị viên không.
     */
    public function isAdmin(): bool
    {
        return $this->hasRole('Admin');
    }

    /*
    |--------------------------------------------------------------------------
    | Accessors & Mutators (Xử lý định dạng dữ liệu)
    |--------------------------------------------------------------------------
    */

    /**
     * Lấy tên đầy đủ kèm cấp bậc (VD: Thượng tá Nguyễn Văn A).
     * Sử dụng: $user->full_name_with_rank
     */
    public function getFullNameWithRankAttribute(): string
    {
        return ($this->cap_bac ? $this->cap_bac . ' ' : '') . $this->name;
    }

    /**
     * Tự động viết hoa chữ cái đầu của tên khi lưu vào database.
     */
    public function setNameAttribute($value)
    {
        $this->attributes['name'] = ucwords(mb_strtolower($value));
    }
}
