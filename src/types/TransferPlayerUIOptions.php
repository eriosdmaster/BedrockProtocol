<?php

/*
 * This file is part of BedrockProtocol.
 * Copyright (C) 2014-2022 PocketMine Team <https://github.com/pmmp/BedrockProtocol>
 *
 * BedrockProtocol is free software: you can redistribute it and/or modify
 * it under the terms of the GNU Lesser General Public License as published by
 * the Free Software Foundation, either version 3 of the License, or
 * (at your option) any later version.
 */

declare(strict_types=1);

namespace pocketmine\network\mcpe\protocol\types;

use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;
use pmmp\encoding\LE;
use pocketmine\network\mcpe\protocol\serializer\CommonTypes;

final class TransferPlayerUIOptions{
	public function __construct(
		public string $titleText = "",
		public string $bodyText = "",
		public bool $titleVisible = false,
		public bool $bodyVisible = false,
		public string $cancelButtonText = "",
		public bool $cancelButtonVisible = false,
		public float $cancelButtonDelaySeconds = 0.0
	){}

	public static function read(ByteBufferReader $in) : self{
		return new self(
			CommonTypes::getString($in),
			CommonTypes::getString($in),
			CommonTypes::getBool($in),
			CommonTypes::getBool($in),
			CommonTypes::getString($in),
			CommonTypes::getBool($in),
			LE::readFloat($in)
		);
	}

	public function write(ByteBufferWriter $out) : void{
		CommonTypes::putString($out, $this->titleText);
		CommonTypes::putString($out, $this->bodyText);
		CommonTypes::putBool($out, $this->titleVisible);
		CommonTypes::putBool($out, $this->bodyVisible);
		CommonTypes::putString($out, $this->cancelButtonText);
		CommonTypes::putBool($out, $this->cancelButtonVisible);
		LE::writeFloat($out, $this->cancelButtonDelaySeconds);
	}
}
