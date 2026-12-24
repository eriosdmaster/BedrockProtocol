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
use pocketmine\network\mcpe\protocol\serializer\CommonTypes;
use function strlen;

final class AudioContentRegistrationEntry{
	public function __construct(
		public string $audioContentId,
		public string $sharedMetadata,
		public string $serverContent,
		public string $playbackContent
	){}

	public static function read(ByteBufferReader $in) : self{
		return new self(
			CommonTypes::getString($in),
			CommonTypes::getString($in),
			CommonTypes::getString($in),
			CommonTypes::getString($in)
		);
	}

	public function write(ByteBufferWriter $out) : void{
		CommonTypes::putString($out, $this->audioContentId);
		CommonTypes::putString($out, $this->sharedMetadata);
		CommonTypes::putString($out, $this->serverContent);
		CommonTypes::putString($out, $this->playbackContent);
	}
}
