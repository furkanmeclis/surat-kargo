<?php

namespace FurkanMeclis\SuratKargo\Data;

class Iletisim extends ValueEntity
{

    /**
     * @var string $Telefon1
     */
    protected $Telefon1 = null;

    /**
     * @var string $Telefon2
     */
    protected $Telefon2 = null;

    /**
     * @var string $Telefon3
     */
    protected $Telefon3 = null;

    /**
     * @var string $Fax1
     */
    protected $Fax1 = null;

    /**
     * @var string $Fax2
     */
    protected $Fax2 = null;

    /**
     * @var string $Fax3
     */
    protected $Fax3 = null;

    /**
     * @var string $EPosta
     */
    protected $EPosta = null;

    /**
     * @var string $Web
     */
    protected $Web = null;

    /**
     * @var string $YetkiliKisi
     */
    protected $YetkiliKisi = null;

    /**
     * @var string $Gorevi
     */
    protected $Gorevi = null;

    /**
     * @param EntityReadState $ReadState
     */
    public function __construct($ReadState)
    {
      parent::__construct($ReadState);
    }

    /**
     * @return string
     */
    public function getTelefon1()
    {
      return $this->Telefon1;
    }

    /**
     * @param string $Telefon1
     * @return \FurkanMeclis\SuratKargo\Data\Iletisim
     */
    public function setTelefon1($Telefon1)
    {
      $this->Telefon1 = $Telefon1;
      return $this;
    }

    /**
     * @return string
     */
    public function getTelefon2()
    {
      return $this->Telefon2;
    }

    /**
     * @param string $Telefon2
     * @return \FurkanMeclis\SuratKargo\Data\Iletisim
     */
    public function setTelefon2($Telefon2)
    {
      $this->Telefon2 = $Telefon2;
      return $this;
    }

    /**
     * @return string
     */
    public function getTelefon3()
    {
      return $this->Telefon3;
    }

    /**
     * @param string $Telefon3
     * @return \FurkanMeclis\SuratKargo\Data\Iletisim
     */
    public function setTelefon3($Telefon3)
    {
      $this->Telefon3 = $Telefon3;
      return $this;
    }

    /**
     * @return string
     */
    public function getFax1()
    {
      return $this->Fax1;
    }

    /**
     * @param string $Fax1
     * @return \FurkanMeclis\SuratKargo\Data\Iletisim
     */
    public function setFax1($Fax1)
    {
      $this->Fax1 = $Fax1;
      return $this;
    }

    /**
     * @return string
     */
    public function getFax2()
    {
      return $this->Fax2;
    }

    /**
     * @param string $Fax2
     * @return \FurkanMeclis\SuratKargo\Data\Iletisim
     */
    public function setFax2($Fax2)
    {
      $this->Fax2 = $Fax2;
      return $this;
    }

    /**
     * @return string
     */
    public function getFax3()
    {
      return $this->Fax3;
    }

    /**
     * @param string $Fax3
     * @return \FurkanMeclis\SuratKargo\Data\Iletisim
     */
    public function setFax3($Fax3)
    {
      $this->Fax3 = $Fax3;
      return $this;
    }

    /**
     * @return string
     */
    public function getEPosta()
    {
      return $this->EPosta;
    }

    /**
     * @param string $EPosta
     * @return \FurkanMeclis\SuratKargo\Data\Iletisim
     */
    public function setEPosta($EPosta)
    {
      $this->EPosta = $EPosta;
      return $this;
    }

    /**
     * @return string
     */
    public function getWeb()
    {
      return $this->Web;
    }

    /**
     * @param string $Web
     * @return \FurkanMeclis\SuratKargo\Data\Iletisim
     */
    public function setWeb($Web)
    {
      $this->Web = $Web;
      return $this;
    }

    /**
     * @return string
     */
    public function getYetkiliKisi()
    {
      return $this->YetkiliKisi;
    }

    /**
     * @param string $YetkiliKisi
     * @return \FurkanMeclis\SuratKargo\Data\Iletisim
     */
    public function setYetkiliKisi($YetkiliKisi)
    {
      $this->YetkiliKisi = $YetkiliKisi;
      return $this;
    }

    /**
     * @return string
     */
    public function getGorevi()
    {
      return $this->Gorevi;
    }

    /**
     * @param string $Gorevi
     * @return \FurkanMeclis\SuratKargo\Data\Iletisim
     */
    public function setGorevi($Gorevi)
    {
      $this->Gorevi = $Gorevi;
      return $this;
    }

}
