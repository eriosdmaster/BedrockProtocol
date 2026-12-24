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

namespace pocketmine\network\mcpe\protocol\types\command;

final class CurrentCmdVersion{
	private function __construct(){}
	public const INVALID = -1;
	public const INITIAL = 1;
	public const TP_ROTATION_CLAMPING = 2;
	public const NEW_BEDROCK_CMD_SYSTEM = 3;
	public const EXECUTE_USES_VEC3 = 4;
	public const CLONE_FIXES = 5;
	public const UPDATE_AQUATIC = 6;
	public const ENTITY_SELECTOR_USES_VEC3 = 7;
	public const CONTAINERS_DONT_DROP_ITEMS_ANYMORE = 8;
	public const FILTERS_OBEY_DIMENSIONS = 9;
	public const EXECUTE_AND_BLOCK_COMMAND_AND_SELF_SELECTOR_FIXES = 10;
	public const INSTANT_EFFECTS_USE_TICKS = 11;
	public const DONT_REGISTER_BROKEN_FUNCTION_COMMANDS = 12;
	public const CLEAR_SPAWN_POINT_COMMAND = 13;
	public const CLONE_AND_TELEPORT_ROTATION_FIXES = 14;
	public const TELEPORT_DIMENSION_FIXES = 15;
	public const CLONE_UPDATE_BLOCK_AND_TIME_FIXES = 16;
	public const CLONE_INTERSECT_FIX = 17;
	public const FUNCTION_EXECUTE_ORDER_AND_CHEST_SLOT_FIX = 18;
	public const NON_TICKING_AREAS_NO_LONGER_CONSIDERED_LOADED = 19;
	public const SPREADPLAYERS_HAZARD_AND_RESOLVE_PLAYER_BY_NAME_FIX = 20;
	public const NEW_EXECUTE_SYNTAX_AND_CHEST_LOOT_TABLE_FIX = 21;
	public const WATERLOGGING_ADDED_TO_STRUCTURE_COMMAND = 22;
	public const SELECTOR_DISTANCE_FILTERED_AND_RELATIVE_ROTATION_FIX = 23;
	public const NEW_SUMMON_COMMAND_ADDED_ROTATION_OPTIONS = 24;
	public const NEW_EXECUTE_RELEASE_ENCHANT_COMMAND_LEVEL_FIX = 25;
	public const EXECUTE_IF_SCORE_FIXES = 26;
	public const REPLACE_ITEM_AND_LOOT_REPLACE_BLOCK_COMMANDS_FIX = 27;
	public const CHANGES_TO_COMMAND_ORIGIN_ROTATION = 28;
	public const REMOVE_AUX_VALUE_PARAMETER_FROM_BLOCK_COMMANDS = 29;
	public const VOLUME_SELECTOR_FIXES = 30;
	public const ENABLE_SUMMON_ROTATION = 31;
	public const SUMMON_COMMAND_DEFAULT_ROTATION = 32;
	public const POSITIONAL_DIMENSION_FILTERING = 33;
	public const COMMAND_SELECTOR_HAS_ITEM_FILTER_NO_LONGER_CALLS_SAME_ITEM_FUNCTION = 34;
	public const AGENT_SWEEPING_BLOCK_TEST = 34;
	public const BLOCK_STATE_EQUALS = 35;
	public const COMMAND_POSITION_FIX = 35;
	public const COMMAND_SELECTOR_HAS_ITEM_FILTER_USES_DATA_AS_DAMAGE = 36;
	public const EXECUTE_DETECT_CONDITION_SUBCOMMAND_NOT_ALLOW_NON_LOADED_BLOCKS = 37;
	public const REMOVE_SUICIDE_KEYWORD = 38;
	public const CLONE_CONTAINER_BLOCK_ENTITY_REMOVAL_FIX = 39;
	public const STOP_SOUND_MUSIC_FIX = 40;
	public const SPREAD_PLAYERS_STUCK_IN_GROUND_FIX_AND_MAX_HEIGHT_PARAMETER = 41;
	public const LOCATE_STRUCTURE_OUTPUT = 42;
	public const POST_BLOCK_FLATTENING = 43;
	public const TEST_FOR_BLOCK_COMMAND_DOES_NOT_IGNORE_BLOCK_STATE = 44;
	public const GAME_TEST_RUN_SET_MULTI_TAG = 56;
	public const SAME_ACTOR_BLOCK_REPLACEMENT_RETAINS_ITEMS_FIX = 57;
	public const COUNT = 58;
	public const LATEST = 57;
}
