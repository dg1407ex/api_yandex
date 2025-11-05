<?php
namespace api;
class yandex{
    public function __construct()
    {
        $this->endpoints=[
            'categories'=>'https://api.partner.market.yandex.ru/categories/tree',
            'features'=>'https://api.partner.market.yandex.ru/category/{categoryId}/parameters',
            'update_goods'=>'https://api.partner.market.yandex.ru/businesses/{businessId}/offer-mappings/update',
            'campaigns'=>'https://api.partner.market.yandex.ru/campaigns'
        ];
        $this->key=\config::$params['app']['api_key'];
        $this->curl=new \curl();
        $this->curl->setHeaders([
            "Api-Key: {$this->key}",
            "Content-type:application/json",
        ]);

    }

    public function getCategories(){
        $a=$this->curl->post($this->endpoints["categories"]);
        $Json=json_decode($this->curl->post($this->endpoints["categories"]));
        if($Json->status=='OK') return new \answerApi($a, true, $this->curl->getCode(), $Json->result);
        else return new \answerApi($a, false, $this->curl->getCode(), $Json->errors);
    }
    public static function categoriesHandler($categories, $pid=null){
        $result=[];
        foreach ($categories as $category){
            $item['id']=$category->id;
            $item['name']=$category->name;
            $item['pid']=$pid;
            $item['end']=count((array)$category->children)==0;
            $result[$category->id]=$item;
            if($category->children) {
                $child=self::categoriesHandler($category->children, $category->id);
                $result=array_merge($result, $child);
            }

        }
        return $result;
    }
    public function getFeatures($cid){
        $url = str_replace('{categoryId}', (int)$cid, $this->endpoints["features"]);
        $r=json_decode($this->curl->post($url));
        if($r->status=='OK') return $r->result;
    }
    public function updateGoods($package){
        $url = str_replace('{businessId}', BUSINESS_ID, $this->endpoints["update_goods"]);
        $count = count($package);
        $package=['offerMappings'=>$package];
        $a=$this->curl->post($url, json_encode($package));
        $r=json_decode($a);
        if($r->status=='OK') return ['count'=>$count, 'status'=>'OK', 'result'=>$a];
        return ['status'=>$r->status, 'errors'=>$r->errors, 'result'=>$a];

    }
    public function getCampaings(){
        $a=$this->curl->get($this->endpoints["campaigns"]);
        $r=json_decode($a);
        if($r->status=='OK') return ['status'=>'OK', 'result'=>$a];
        return ['status'=>$r->status, 'errors'=>$r->errors, 'result'=>$a];
    }

}