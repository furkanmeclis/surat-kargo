<?php

namespace FurkanMeclis\SuratKargo\Data;

class ArrayOfSiparisBilgisi implements \ArrayAccess, \Iterator, \Countable
{

    /**
     * @var SiparisBilgisi[] $SiparisBilgisi
     */
    protected $SiparisBilgisi = null;

    
    public function __construct()
    {
    
    }

    /**
     * @return SiparisBilgisi[]
     */
    public function getSiparisBilgisi()
    {
      return $this->SiparisBilgisi;
    }

    /**
     * @param SiparisBilgisi[] $SiparisBilgisi
     * @return \FurkanMeclis\SuratKargo\Data\ArrayOfSiparisBilgisi
     */
    public function setSiparisBilgisi(array $SiparisBilgisi = null)
    {
      $this->SiparisBilgisi = $SiparisBilgisi;
      return $this;
    }

    /**
     * ArrayAccess implementation
     *
     * @param mixed $offset An offset to check for
     * @return boolean true on success or false on failure
     */
    public function offsetExists($offset)
    {
      return isset($this->SiparisBilgisi[$offset]);
    }

    /**
     * ArrayAccess implementation
     *
     * @param mixed $offset The offset to retrieve
     * @return SiparisBilgisi
     */
    public function offsetGet($offset)
    {
      return $this->SiparisBilgisi[$offset];
    }

    /**
     * ArrayAccess implementation
     *
     * @param mixed $offset The offset to assign the value to
     * @param SiparisBilgisi $value The value to set
     * @return void
     */
    public function offsetSet($offset, $value)
    {
      if (!isset($offset)) {
        $this->SiparisBilgisi[] = $value;
      } else {
        $this->SiparisBilgisi[$offset] = $value;
      }
    }

    /**
     * ArrayAccess implementation
     *
     * @param mixed $offset The offset to unset
     * @return void
     */
    public function offsetUnset($offset)
    {
      unset($this->SiparisBilgisi[$offset]);
    }

    /**
     * Iterator implementation
     *
     * @return SiparisBilgisi Return the current element
     */
    public function current()
    {
      return current($this->SiparisBilgisi);
    }

    /**
     * Iterator implementation
     * Move forward to next element
     *
     * @return void
     */
    public function next()
    {
      next($this->SiparisBilgisi);
    }

    /**
     * Iterator implementation
     *
     * @return string|null Return the key of the current element or null
     */
    public function key()
    {
      return key($this->SiparisBilgisi);
    }

    /**
     * Iterator implementation
     *
     * @return boolean Return the validity of the current position
     */
    public function valid()
    {
      return $this->key() !== null;
    }

    /**
     * Iterator implementation
     * Rewind the Iterator to the first element
     *
     * @return void
     */
    public function rewind()
    {
      reset($this->SiparisBilgisi);
    }

    /**
     * Countable implementation
     *
     * @return SiparisBilgisi Return count of elements
     */
    public function count()
    {
      return count($this->SiparisBilgisi);
    }

}
