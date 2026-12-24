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

final class BuildPlatform{
	private function __construct(){}
	public const GOOGLE = 1;
	public const IOS = 2;
	public const OSX = 3;
	public const AMAZON = 4;
	public const WIN32 = 8;
	public const DEDICATED = 9;
	public const SONY = 11;
	public const NINTENDO = 12;
	public const XBOX = 13;
	public const LINUX = 15;
	public const UNKNOWN = -1;
}
