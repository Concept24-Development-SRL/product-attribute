<?php

namespace Concept24\ProductAttribute;

use App\Modules\Catalog\Models\Attribute;
use App\Modules\Catalog\Models\AttributeValue;
use App\Modules\Catalog\Models\Category;
use App\Modules\Catalog\Models\ProductAttributeModel;
use Cviebrock\EloquentSluggable\Services\SlugService;
use Laravel\Nova\Fields\Field;
use Laravel\Nova\Http\Requests\NovaRequest;

class ProductAttribute extends Field
{
    /**
     * The field's component.
     *
     * @var string
     */
    public $component = 'product-attribute';

    /**
     * Set attribute values options
     * @param null $attribute_id
     * @return ProductAttribute
     */
    public function options($model=null,$attribute_id=null)
    {

        $options = [];
        $values_selected = [];
        $attributesvalues = (array) $model->attributesvalues;

        if (array_key_exists($attribute_id,$attributesvalues))
            $values_selected = $attributesvalues[$attribute_id];

            $attribute_obj = Attribute::find($attribute_id);
            if(isset($attribute_obj->attribute_group)){
                $group_name = $attribute_obj->attribute_group->name;
                $this->name = $attribute_obj->name . ' (' . $group_name . ')';
            }
//        $model->load('caracteristics_value');
//
//        $caracteriscs_values = $model->caracteristics_value()->wherePivot('attribute_id',$attribute_id)->get();
//
//        $values_selected = [];
//        foreach($caracteriscs_values as $cv)
//            $values_selected[] = $cv->name;
//
//        $options = [];
//        if ($attribute_id){
//            $attrValues = AttributeValue::where('attribute_id',$attribute_id)->get();
//            foreach($attrValues as $value)
//                $options[] = [
//                    'value'=>$value->name
//                ];
//        } //endif

        //sugestii
        $options = [];
        if ($attribute_id){
            $attrValues = AttributeValue::where('attribute_id',$attribute_id)->get();
            foreach($attrValues as $value)
                $options[] = [
                    'value'=>$value->name
                ];
        } //endif

        /*if ($values_selected)
        dd($values_selected);*/
        return
            $this->withMeta([
                'attribute_id'=>$attribute_id,
                'options'=>$options,
                'values_selected' => (array)$values_selected,
            ]);
    }


    /**
     * Hydrate the given attribute on the model based on the incoming request.
     *
     * @param  \Laravel\Nova\Http\Requests\NovaRequest  $request
     * @param  string  $requestAttribute
     * @param  object  $model
     * @param  string  $attribute
     * @return void
     */
    protected function fillAttributeFromRequest(NovaRequest $request,$requestAttribute, $model,$attribute)
    {

        //get attribute id
        $attr = collect(explode('_',$attribute));
        $attribute_id = (int)$attr->last();

        $attributesValues = collect((array)$model->attributesvalues);

        $locales = array_keys(config('translatable.locales'));
        $attrValueData = [];

        //compose attribute values
        $inputValues = [];



        if ($request->$attribute){
            $inputValues = (array)json_decode($request->$attribute,true);
        }

        $attrObj = Attribute::find($attribute_id);

        if (!$attrObj){

            return ;
        }


        //attribute&value to sync
        $propAttrValue = [];

        $cast_to = $attrObj->cast_to;

        //check if value is already in the database
        $newAttributeValues[$attrObj->id] = [];

        foreach($inputValues as $value){
            $value_slug = SlugService::createSlug(AttributeValue::class, 'slug', $value, ['unique' => false]);

            //get attribute value object
            $attrValueObj = AttributeValue::firstOrCreate(['slug'=>$value_slug,'attribute_id'=>$attrObj->id]);

            //create translation only if the entry was recently created
            if ($attrValueObj->wasRecentlyCreated){

                foreach ($locales as $lang) {
                    $attrValueObj->{'name:'.$lang} = $value;

                } //endforeach translate attribute value

                $attrValueObj->save();

            } //endif was recently created

            $uuID = $attrObj->id+$attrValueObj->id;
            $propAttrValue[$uuID] = [
                'attribute_id' => $attrObj->id,
                'attribute_value_id' => $attrValueObj->id,
            ];

            $newAttributeValues[$attrObj->id][] = $value;

        }

        //detach all model attribute values
        $modelAttrValue = ProductAttributeModel::where('product_id',$model->id)
            ->where('attribute_id',$attrObj->id)
            ->delete();

        $attributesValues[$attrObj->id] = $newAttributeValues[$attrObj->id];
        $model->attributesvalues = $attributesValues;


        //attach new attribute values
        $model->caracteristics()->attach($propAttrValue);


    }

}
