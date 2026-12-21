function plusMinus($arr) {
    // Write your code here
    $countEle = [];
    for($i=0; $i < count($arr) ; $i++) {
        if(empty($countEle[$arr[$i]])) {
            $countEle[$arr[$i]] = 1;
        }
        else
            $countEle[$arr[$i]] +=1;
    }
    print_r($countEle);
}
