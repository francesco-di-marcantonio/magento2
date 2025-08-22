#!/bin/bash
docker build -f docker/Dockerfile -t  $0 .
docker push $0
