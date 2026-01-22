<?php

namespace FurkanMeclis\SuratKargo\Data;

class TakipNodanKargoTeslimatBilgisi
{

    /**
     * @var string $key
     */
    protected $key = null;

    /**
     * @var string $takipNo
     */
    protected $takipNo = null;

    /**
     * @param string $key
     * @param string $takipNo
     */
    public function __construct($key, $takipNo)
    {
      $this->key = $key;
      $this->takipNo = $takipNo;
    }

    /**
     * @return string
     */
    public function getKey()
    {
      return $this->key;
    }

    /**
     * @param string $key
     * @return \FurkanMeclis\SuratKargo\Data\TakipNodanKargoTeslimatBilgisi
     */
    public function setKey($key)
    {
      $this->key = $key;
      return $this;
    }

    /**
     * @return string
     */
    public function getTakipNo()
    {
      return $this->takipNo;
    }

    /**
     * @param string $takipNo
     * @return \FurkanMeclis\SuratKargo\Data\TakipNodanKargoTeslimatBilgisi
     */
    public function setTakipNo($takipNo)
    {
      $this->takipNo = $takipNo;
      return $this;
    }

}
