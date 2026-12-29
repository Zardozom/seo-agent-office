#!/usr/bin/env python3
"""Lightweight FastMCP server for Yandex Webmaster API v4 & Bing Webmaster API."""

from __future__ import annotations

import os
import urllib.parse
from typing import Any

import requests
from fastmcp import FastMCP

mcp = FastMCP("seo-indexing-mcp")
TIMEOUT = 25


def _ya_headers() -> dict[str, str]:
    token = os.environ.get("YANDEX_WEBMASTER_TOKEN", "").strip()
    if not token:
        raise RuntimeError("YANDEX_WEBMASTER_TOKEN is not set")
    return {"Authorization": f"OAuth {token}"}


def _ya_user_id() -> int:
    resp = requests.get("https://api.webmaster.yandex.net/v4/user", headers=_ya_headers(), timeout=TIMEOUT)
    resp.raise_for_status()
    return int(resp.json()["user_id"])


@mcp.tool()
def yandex_list_hosts() -> dict[str, Any]:
    """List verified hosts in Yandex Webmaster."""
    uid = _ya_user_id()
    resp = requests.get(
        f"https://api.webmaster.yandex.net/v4/user/{uid}/hosts",
        headers=_ya_headers(),
        timeout=TIMEOUT,
    )
    resp.raise_for_status()
    return resp.json()


@mcp.tool()
def yandex_in_search_samples(host_id: str, limit: int = 100, offset: int = 0) -> dict[str, Any]:
    """Get sample URLs currently indexed in Yandex Search for a host_id (e.g. 'https:seorost.ru:443')."""
    uid = _ya_user_id()
    enc = urllib.parse.quote(host_id, safe="")
    resp = requests.get(
        f"https://api.webmaster.yandex.net/v4/user/{uid}/hosts/{enc}/search-urls/in-search/samples",
        headers=_ya_headers(),
        params={"limit": limit, "offset": offset},
        timeout=TIMEOUT,
    )
    resp.raise_for_status()
    return resp.json()


@mcp.tool()
def yandex_recrawl_url(host_id: str, url: str) -> dict[str, Any]:
    """Submit a URL for recrawling in Yandex Webmaster."""
    uid = _ya_user_id()
    enc = urllib.parse.quote(host_id, safe="")
    resp = requests.post(
        f"https://api.webmaster.yandex.net/v4/user/{uid}/hosts/{enc}/recrawl/queue",
        headers=_ya_headers(),
        json={"url": url},
        timeout=TIMEOUT,
    )
    resp.raise_for_status()
    return resp.json()


@mcp.tool()
def bing_get_url_info(site_url: str, url: str) -> dict[str, Any]:
    """Check indexing status of a URL in Bing Webmaster API (covers ChatGPT Search)."""
    api_key = os.environ.get("BING_WEBMASTER_API_KEY", "").strip()
    if not api_key:
        raise RuntimeError("BING_WEBMASTER_API_KEY is not set")
    resp = requests.get(
        "https://ssl.bing.com/webmaster/api.svc/json/GetUrlInfo",
        params={"apikey": api_key, "siteUrl": site_url, "url": url},
        timeout=TIMEOUT,
    )
    resp.raise_for_status()
    return resp.json()


@mcp.tool()
def bing_submit_url(site_url: str, url: str) -> dict[str, Any]:
    """Submit a URL for indexing in Bing Webmaster API."""
    api_key = os.environ.get("BING_WEBMASTER_API_KEY", "").strip()
    if not api_key:
        raise RuntimeError("BING_WEBMASTER_API_KEY is not set")
    resp = requests.post(
        "https://ssl.bing.com/webmaster/api.svc/json/SubmitUrl",
        params={"apikey": api_key},
        json={"siteUrl": site_url, "url": url},
        timeout=TIMEOUT,
    )
    resp.raise_for_status()
    return resp.json()


if __name__ == "__main__":
    host = os.environ.get("MCP_HOST", "0.0.0.0")
    port = int(os.environ.get("MCP_PORT", "8080"))
    mcp.run(transport="streamable-http", host=host, port=port)
