FROM debian:latest
RUN apt update
RUN apt install build-essential -y
ADD SumaVE.cpp / 
RUN g++ /SumaVE.cpp
ENV AA=0
ENV BB=0
CMD /a.out
