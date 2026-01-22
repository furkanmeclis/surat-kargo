<?php

namespace FurkanMeclis\SuratKargo\Data;

class TeslimatBilgisiSonuc
{

    /**
     * @var int $HataSonucu
     */
    protected $HataSonucu = null;

    /**
     * @var string $HataAciklamasi
     */
    protected $HataAciklamasi = null;

    /**
     * @var TeslimatBilgisi $TeslimatBilgisi
     */
    protected $TeslimatBilgisi = null;

    /**
     * @param int $HataSonucu
     */
    public function __construct($HataSonucu)
    {
      $this->HataSonucu = $HataSonucu;
    }

    /**
     * @return int
     */
    public function getHataSonucu()
    {
      return $this->HataSonucu;
    }

    /**
     * @param int $HataSonucu
     * @return \FurkanMeclis\SuratKargo\Data\TeslimatBilgisiSonuc
     */
    public function setHataSonucu($HataSonucu)
    {
      $this->HataSonucu = $HataSonucu;
      return $this;
    }

    /**
     * @return string
     */
    public function getHataAciklamasi()
    {
      return $this->HataAciklamasi;
    }

    /**
     * @param string $HataAciklamasi
     * @return \FurkanMeclis\SuratKargo\Data\TeslimatBilgisiSonuc
     */
    public function setHataAciklamasi($HataAciklamasi)
    {
      $this->HataAciklamasi = $HataAciklamasi;
      return $this;
    }

    /**
     * @return TeslimatBilgisi
     */
    public function getTeslimatBilgisi()
    {
      return $this->TeslimatBilgisi;
    }

    /**
     * @param TeslimatBilgisi $TeslimatBilgisi
     * @return \FurkanMeclis\SuratKargo\Data\TeslimatBilgisiSonuc
     */
    public function setTeslimatBilgisi($TeslimatBilgisi)
    {
      $this->TeslimatBilgisi = $TeslimatBilgisi;
      return $this;
    }

}
