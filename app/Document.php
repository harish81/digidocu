<?php

namespace App;

use Auth;
use Eloquent as Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

/**
 * Class Document
 *
 * @package App
 * @version November 13, 2019, 3:00 pm IST
 * @property int $id
 * @property int|null $verified_by
 * @property string|null $verified_at
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property-read Collection|File[] $files
 * @property-read int|null $files_count
 * @property-read mixed $is_verified
 * @property-read Collection|Tag[] $tags
 * @property-read int|null $tags_count
 * @property-read User|null $verifiedBy
 * @method static Builder|Document newModelQuery()
 * @method static Builder|Document newQuery()
 * @method static Builder|Document query()
 * @method static Builder|Document whereCreatedAt($value)
 * @method static Builder|Document whereCreatedBy($value)
 * @method static Builder|Document whereCustomFields($value)
 * @method static Builder|Document whereDescription($value)
 * @method static Builder|Document whereId($value)
 * @method static Builder|Document whereName($value)
 * @method static Builder|Document whereStatus($value)
 * @method static Builder|Document whereUpdatedAt($value)
 * @method static Builder|Document whereVerifiedAt($value)
 * @method static Builder|Document whereVerifiedBy($value)
 * @mixin Model
 * @property string $name
 * @property string|null $description
 * @property string $status
 * @property int $created_by
 * @property array|null $custom_fields
 * @property-read Collection|Activity[] $activities
 * @property-read int|null $activities_count
 * @property-read User $createdBy
 */
class Document extends Model
{

    public $table = 'documents';

    public $fillable = [
        'name',
        'description',
        'status',
        'created_by',
        'custom_fields',
        'verified_at',
        'verified_by'
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'id' => 'integer',
        'name' => 'string',
        'description' => 'string',
        'status' => 'string',
        'created_by' => 'integer',
        'verified_by' => 'integer',
        'custom_fields' => 'array'
    ];

    /**
     * Validation rules
     *
     * @var array
     */
    public static array $rules = [
        'name' => 'required',
        'description' => 'nullable',
        'tags' => 'required',
        'custom_fields' => 'nullable'
    ];

    /**
     * @return BelongsTo
     **/
    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by', 'id');
    }

    /**
     * @return BelongsTo
     **/
    public function verifiedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by', 'id');
    }

    public function tags(): BelongsToMany
    {
        return $this->belongsToMany(Tag::class,'documents_tags','document_id','tag_id');
    }

    public function getIsVerifiedAttribute(): bool
    {
        return !empty($this->verified_by) && !empty($this->verified_at) && $this->status===config('constants.STATUS.APPROVED');
    }

    public function files(): HasMany
    {
        return $this->hasMany(File::class,'document_id', 'id');
    }

    public function activities(): HasMany
    {
        return $this->hasMany(Activity::class,'document_id', 'id')
            ->orderByDesc('id');
    }

    public function newActivity($activity_text,$include_document=true): void
    {
        if($include_document){
            $activity_text .= " : ".'<a href="'.route('documents.show',$this->id).'">'.$this->name."</a>";
        }
        Activity::create([
            'activity' => $activity_text,
            'created_by' => Auth::id(),
            'document_id' => $this->id,
        ]);
    }
}
