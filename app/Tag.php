<?php

namespace App;

use Eloquent as Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Carbon;

/**
 * Class Tag
 *
 * @package App
 * @version November 12, 2019, 3:57 pm IST
 * @property User createdBy
 * @property string name
 * @property string color
 * @property integer created_by
 * @property string custom_fields
 * @property int $id
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property-read Collection|Document[] $documents
 * @property-read int|null $documents_count
 * @method static Builder|Tag newModelQuery()
 * @method static Builder|Tag newQuery()
 * @method static Builder|Tag query()
 * @method static Builder|Tag whereColor($value)
 * @method static Builder|Tag whereCreatedAt($value)
 * @method static Builder|Tag whereCreatedBy($value)
 * @method static Builder|Tag whereCustomFields($value)
 * @method static Builder|Tag whereId($value)
 * @method static Builder|Tag whereName($value)
 * @method static Builder|Tag whereUpdatedAt($value)
 * @mixin Model
 */
class Tag extends Model
{

    public $table = 'tags';

    public $fillable = [
        'name',
        'color',
        'created_by',
        'custom_fields'
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'id' => 'integer',
        'name' => 'string',
        'color' => 'string',
        'created_by' => 'integer',
        'custom_fields' => 'array'
    ];

    /**
     * Validation rules
     *
     * @var array
     */
    public static array $rules = [
        'name' => 'required|unique:tags,name',
        'color' => 'required',
    ];

    /**
     * @return BelongsTo
     **/
    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by', 'id');
    }

    public function documents(): BelongsToMany
    {
        return $this->belongsToMany(Document::class, 'documents_tags', 'tag_id','document_id');
    }
}
