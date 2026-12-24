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

namespace pocketmine\network\mcpe\protocol\types\command;

use Ramsey\Uuid\UuidInterface;

class CommandOriginData{
	public const ORIGIN_PLAYER = "player";
	public const ORIGIN_BLOCK = "commandblock";
	public const ORIGIN_MINECART_BLOCK = "minecartcommandblock";
	public const ORIGIN_DEV_CONSOLE = "devconsole";
	public const ORIGIN_TEST = "test";
	public const ORIGIN_AUTOMATION_PLAYER = "automationplayer";
	public const ORIGIN_CLIENT_AUTOMATION = "clientautomation";
	public const ORIGIN_DEDICATED_SERVER = "dedicatedserver";
	public const ORIGIN_ENTITY = "entity";
	public const ORIGIN_VIRTUAL = "virtual";
	public const ORIGIN_GAME_ARGUMENT = "gameargument";
	public const ORIGIN_ENTITY_SERVER = "entityserver";
	public const ORIGIN_PRECOMPILED = "precompiled";
	public const ORIGIN_GAME_DIRECTOR_ENTITY_SERVER = "gamedirectorentityserver";
	public const ORIGIN_SCRIPTING = "scripting";
	public const ORIGIN_EXECUTE_CONTEXT = "executecontext";

	public const ORIGIN_PLAYER_ID = 0;
	public const ORIGIN_BLOCK_ID = 1;
	public const ORIGIN_MINECART_BLOCK_ID = 2;
	public const ORIGIN_DEV_CONSOLE_ID = 3;
	public const ORIGIN_TEST_ID = 4;
	public const ORIGIN_AUTOMATION_PLAYER_ID = 5;
	public const ORIGIN_CLIENT_AUTOMATION_ID = 6;
	public const ORIGIN_DEDICATED_SERVER_ID = 7;
	public const ORIGIN_ENTITY_ID = 8;
	public const ORIGIN_VIRTUAL_ID = 9;
	public const ORIGIN_GAME_ARGUMENT_ID = 10;
	public const ORIGIN_ENTITY_SERVER_ID = 11;
	public const ORIGIN_PRECOMPILED_ID = 12;
	public const ORIGIN_GAME_DIRECTOR_ENTITY_SERVER_ID = 13;
	public const ORIGIN_SCRIPTING_ID = 14;
	public const ORIGIN_EXECUTE_CONTEXT_ID = 15;

	public string $type;
	public UuidInterface $uuid;
	public string $requestId;
	public int $playerActorUniqueId;
}
