<?php

namespace FurkanMeclis\SuratKargo\Data;

class SistemBilgileri extends ValueEntity
{

    /**
     * @var string $InsertLogin
     */
    protected $InsertLogin = null;

    /**
     * @var \DateTime $InsertTime
     */
    protected $InsertTime = null;

    /**
     * @var string $TransactionId
     */
    protected $TransactionId = null;

    /**
     * @var string $UpdateLogin
     */
    protected $UpdateLogin = null;

    /**
     * @var \DateTime $UpdateTime
     */
    protected $UpdateTime = null;

    /**
     * @var string $InsertTerminal
     */
    protected $InsertTerminal = null;

    /**
     * @var string $UpdateTerminal
     */
    protected $UpdateTerminal = null;

    /**
     * @var base64Binary $Timestamp
     */
    protected $Timestamp = null;

    /**
     * @param EntityReadState $ReadState
     * @param \DateTime $InsertTime
     * @param \DateTime $UpdateTime
     */
    public function __construct($ReadState, \DateTime $InsertTime, \DateTime $UpdateTime)
    {
      parent::__construct($ReadState);
      $this->InsertTime = $InsertTime->format(\DateTime::ATOM);
      $this->UpdateTime = $UpdateTime->format(\DateTime::ATOM);
    }

    /**
     * @return string
     */
    public function getInsertLogin()
    {
      return $this->InsertLogin;
    }

    /**
     * @param string $InsertLogin
     * @return \FurkanMeclis\SuratKargo\Data\SistemBilgileri
     */
    public function setInsertLogin($InsertLogin)
    {
      $this->InsertLogin = $InsertLogin;
      return $this;
    }

    /**
     * @return \DateTime
     */
    public function getInsertTime()
    {
      if ($this->InsertTime == null) {
        return null;
      } else {
        try {
          return new \DateTime($this->InsertTime);
        } catch (\Exception $e) {
          return false;
        }
      }
    }

    /**
     * @param \DateTime $InsertTime
     * @return \FurkanMeclis\SuratKargo\Data\SistemBilgileri
     */
    public function setInsertTime(\DateTime $InsertTime)
    {
      $this->InsertTime = $InsertTime->format(\DateTime::ATOM);
      return $this;
    }

    /**
     * @return string
     */
    public function getTransactionId()
    {
      return $this->TransactionId;
    }

    /**
     * @param string $TransactionId
     * @return \FurkanMeclis\SuratKargo\Data\SistemBilgileri
     */
    public function setTransactionId($TransactionId)
    {
      $this->TransactionId = $TransactionId;
      return $this;
    }

    /**
     * @return string
     */
    public function getUpdateLogin()
    {
      return $this->UpdateLogin;
    }

    /**
     * @param string $UpdateLogin
     * @return \FurkanMeclis\SuratKargo\Data\SistemBilgileri
     */
    public function setUpdateLogin($UpdateLogin)
    {
      $this->UpdateLogin = $UpdateLogin;
      return $this;
    }

    /**
     * @return \DateTime
     */
    public function getUpdateTime()
    {
      if ($this->UpdateTime == null) {
        return null;
      } else {
        try {
          return new \DateTime($this->UpdateTime);
        } catch (\Exception $e) {
          return false;
        }
      }
    }

    /**
     * @param \DateTime $UpdateTime
     * @return \FurkanMeclis\SuratKargo\Data\SistemBilgileri
     */
    public function setUpdateTime(\DateTime $UpdateTime)
    {
      $this->UpdateTime = $UpdateTime->format(\DateTime::ATOM);
      return $this;
    }

    /**
     * @return string
     */
    public function getInsertTerminal()
    {
      return $this->InsertTerminal;
    }

    /**
     * @param string $InsertTerminal
     * @return \FurkanMeclis\SuratKargo\Data\SistemBilgileri
     */
    public function setInsertTerminal($InsertTerminal)
    {
      $this->InsertTerminal = $InsertTerminal;
      return $this;
    }

    /**
     * @return string
     */
    public function getUpdateTerminal()
    {
      return $this->UpdateTerminal;
    }

    /**
     * @param string $UpdateTerminal
     * @return \FurkanMeclis\SuratKargo\Data\SistemBilgileri
     */
    public function setUpdateTerminal($UpdateTerminal)
    {
      $this->UpdateTerminal = $UpdateTerminal;
      return $this;
    }

    /**
     * @return base64Binary
     */
    public function getTimestamp()
    {
      return $this->Timestamp;
    }

    /**
     * @param base64Binary $Timestamp
     * @return \FurkanMeclis\SuratKargo\Data\SistemBilgileri
     */
    public function setTimestamp($Timestamp)
    {
      $this->Timestamp = $Timestamp;
      return $this;
    }

}
