<?php

class Database extends PDO
{
	
	public function __construct($DB_TYPE, $DB_HOST, $DB_NAME, $DB_USER, $DB_PASS)
	{
		parent::__construct($DB_TYPE.':host='.$DB_HOST.';dbname='.$DB_NAME, $DB_USER, $DB_PASS);
		
		//parent::setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTIONS);
	}
	
	/**
	 * select
	 * @param string $sql An SQL string
	 * @param array $array Paramters to bind
	 * @param constant $fetchMode A PDO Fetch mode
	 * @return mixed
	 */
	public function select($sql, $array = array(), $fetchMode = PDO::FETCH_ASSOC)
	{
		$sth = $this->prepare($sql);
		foreach ($array as $key => $value) {
			$sth->bindValue("$key", $value);
		}
		
		$sth->execute();
		return $sth->fetchAll($fetchMode);
	}
	
	/**
	 * insert
	 * @param string $table A name of table to insert into
	 * @param string $data An associative array
	 */
	public function insert($table, $data)
	{
		ksort($data);
		
		$fieldNames = implode('`, `', array_keys($data));
		$fieldValues = ':' . implode(', :', array_keys($data));
		
		$sth = $this->prepare("INSERT INTO $table (`$fieldNames`) VALUES ($fieldValues)");
		
		foreach ($data as $key => $value) {
			$sth->bindValue(":$key", $value);
		}
		
		if($sth->execute()) {
			return $this->lastInsertId();
		}
		else {
			return false;
		}
	}
	

	public function insertPro($pro, $data)
	{
		
		$fieldNames = implode(', ', array_keys($data));
		//$fieldValues = ':' . implode(', :', array_keys($data));
		
		$sth = $this->prepare("CALL ".$pro."(".$fieldNames.")");
		//print_r($sth);
		
		foreach ($data as $key => $value) {
			
			$sth->bindValue("$key", $value);
			//print_r($sth->bindValue("$key", $value)); 
		}

		if($sth->execute()) {
			return $this->lastInsertId();
		}
		else {
			return false;
		}
		
		//print_r($sth->errorInfo());
	}

	/**
	 * update
	 * @param string $table A name of table to insert into
	 * @param string $data An associative array
	 * @param string $where the WHERE query part
	 */
	public function update($table, $data, $where)
	{
		ksort($data);
		
		$fieldDetails = NULL;
		foreach($data as $key=> $value) {
			$fieldDetails .= "`$key`=:$key,";
		}
		$fieldDetails = rtrim($fieldDetails, ',');
		
		$sth = $this->prepare("UPDATE $table SET $fieldDetails WHERE $where");
		
		foreach ($data as $key => $value) {
			$sth->bindValue(":$key", $value);
		}
		
		$sth->execute();
	}
	
	/**
	 * delete
	 * 
	 * @param string $table
	 * @param string $where
	 * @param integer $limit
	 * @return integer Affected Rows
	 */
	public function delete($table, $where, $limit = 1)
	{
		return $this->exec("DELETE FROM $table WHERE $where LIMIT $limit");
	}


	public function _insert_($table,$arr)
{

$res=$this->select(" describe ".$table);
$cols=array();
foreach($res as $rs)
{
$cols[]=$rs['Field'];
}
$insert=array();
foreach($arr as $key=>$value)
{
	if(!is_array($value))
	{
		$key=strtolower($key);
		if(in_array($key,$cols))
		{
         $insert[$key]=$value;
		}

	}

}

$lid=$this->insert($table,$insert);

return $lid;

}

function _update_($table,$arr,$where)
{

$res=$this->select(" describe ".$table);
$cols=array();
foreach($res as $rs)
{
$cols[]=$rs['Field'];
}
$update=array();
foreach($arr as $key=>$value)
{
	if(!is_array($value))
	{
		$key=strtolower($key);
		if(in_array($key,$cols))
		{
         $update[$key]=$value;
		}

	}

}
$ret=$this->update($table,$update,$where);

	return $ret;


}
	
}