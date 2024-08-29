<?php

namespace App;

use Eloquent as Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * Class File
 *
 * @package App
 * @version November 15, 2019, 12:21 pm IST
 * @property Document document
 * @property FileType fileType
 * @property User createdBy
 * @property string name
 * @property string file
 * @property integer document_id
 * @property integer file_type_id
 * @property integer created_by
 * @property string custom_fields
 * @property int $id
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @method static Builder|File newModelQuery()
 * @method static Builder|File newQuery()
 * @method static Builder|File query()
 * @method static Builder|File whereCreatedAt($value)
 * @method static Builder|File whereCreatedBy($value)
 * @method static Builder|File whereCustomFields($value)
 * @method static Builder|File whereDocumentId($value)
 * @method static Builder|File whereFile($value)
 * @method static Builder|File whereFileTypeId($value)
 * @method static Builder|File whereId($value)
 * @method static Builder|File whereName($value)
 * @method static Builder|File whereUpdatedAt($value)
 * @mixin Model
 */
class File extends Model
{

    public $table = 'files';


    public $fillable = [
        'name',
        'file',
        'document_id',
        'file_type_id',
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
        'file' => 'string',
        'document_id' => 'integer',
        'file_type_id' => 'integer',
        'created_by' => 'integer',
        'custom_fields' => 'array'
    ];

    /**
     * @return BelongsTo
     **/
    public function document(): BelongsTo
    {
        return $this->belongsTo(Document::class, 'document_id', 'id');
    }

    /**
     * @return BelongsTo
     **/
    public function fileType(): BelongsTo
    {
        return $this->belongsTo(FileType::class, 'file_type_id', 'id');
    }

    /**
     * @return BelongsTo
     **/
    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by', 'id');
    }


}
