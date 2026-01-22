<?php

namespace FurkanMeclis\SuratKargo\Data;

class KargomNeredeDetay
{

    /**
     * @var string $Key
     */
    protected $Key = null;

    /**
     * @var string $EvrakTakipNo
     */
    protected $EvrakTakipNo = null;

    /**
     * @var boolean $hareketlerigetir
     */
    protected $hareketlerigetir = null;

    /**
     * @param string $Key
     * @param string $EvrakTakipNo
     * @param boolean $hareketlerigetir
     */
    public function __construct($Key, $EvrakTakipNo, $hareketlerigetir)
    {
      $this->Key = $Key;
      $this->EvrakTakipNo = $EvrakTakipNo;
      $this->hareketlerigetir = $hareketlerigetir;
    }

    /**
     * @return string
     */
    public function getKey()
    {
      return $this->Key;
    }

    /**
     * @param string $Key
     * @return \FurkanMeclis\SuratKargo\Data\KargomNeredeDetay
     */
    public function setKey($Key)
    {
      $this->Key = $Key;
      return $this;
    }

    /**
     * @return string
     */
    public function getEvrakTakipNo()
    {
      return $this->EvrakTakipNo;
    }

    /**
     * @param string $EvrakTakipNo
     * @return \FurkanMeclis\SuratKargo\Data\KargomNeredeDetay
     */
    public function setEvrakTakipNo($EvrakTakipNo)
    {
      $this->EvrakTakipNo = $EvrakTakipNo;
      return $this;
    }

    /**
     * @return boolean
     */
    public function getHareketlerigetir()
    {
      return $this->hareketlerigetir;
    }

    /**
     * @param boolean $hareketlerigetir
     * @return \FurkanMeclis\SuratKargo\Data\KargomNeredeDetay
     */
    public function setHareketlerigetir($hareketlerigetir)
    {
      $this->hareketlerigetir = $hareketlerigetir;
      return $this;
    }

}
